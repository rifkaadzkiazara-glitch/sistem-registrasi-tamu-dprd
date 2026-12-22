<?php

namespace Tests\Feature;

use App\Models\Kunjungan;
use App\Models\Tamu;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RekapReportTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);

        DB::purge('sqlite');
        DB::reconnect('sqlite');

        Artisan::call('migrate');
    }

    private function createVisit(array $tamuData, array $kunjunganData): Kunjungan
    {
        $tamu = Tamu::create(array_merge([
            'nama' => 'Tamu Uji',
            'no_hp' => '081234567890',
            'instansi' => 'Instansi Uji',
            'alamat' => 'Bogor',
        ], $tamuData));

        return Kunjungan::create(array_merge([
            'tamu_id' => $tamu->id,
            'tanggal' => '2026-12-04',
            'jam_registrasi' => '09:00:00',
            'keperluan' => 'Koordinasi',
            'tujuan' => 'Sekretariat',
            'pihak_ditemui' => 'Kepala Bagian',
            'status' => 'Terdaftar',
        ], $kunjunganData));
    }

    public function test_rekap_and_exports_require_admin_session()
    {
        $this->get(route('admin.rekap'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.rekap.pdf'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.rekap.csv'))->assertRedirect(route('admin.login'));
    }

    public function test_rekap_filters_visits_by_date_range()
    {
        $this->createVisit(['nama' => 'Tamu November'], ['tanggal' => '2026-11-28', 'status' => 'Terdaftar']);
        $this->createVisit(['nama' => 'Tamu Awal Desember'], ['tanggal' => '2026-12-02', 'status' => 'Terlaksana']);
        $this->createVisit(['nama' => 'Tamu Pertengahan Desember'], ['tanggal' => '2026-12-10', 'status' => 'Terdaftar']);

        // Tanpa filter: tampil semua
        $this->withSession(['admin_login' => true])
            ->get(route('admin.rekap'))
            ->assertOk()
            ->assertSee('Semua Periode')
            ->assertSee('Tamu November')
            ->assertSee('Tamu Awal Desember')
            ->assertSee('Tamu Pertengahan Desember')
            ->assertSee('Download PDF')
            ->assertSee('Download CSV');

        // Filter rentang lengkap
        $this->withSession(['admin_login' => true])
            ->get(route('admin.rekap', [
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-05',
            ]))
            ->assertOk()
            ->assertSee('01-12-2026 s/d 05-12-2026')
            ->assertSee('Tamu Awal Desember')
            ->assertDontSee('Tamu November')
            ->assertDontSee('Tamu Pertengahan Desember');

        // Filter tanggal_mulai saja
        $this->withSession(['admin_login' => true])
            ->get(route('admin.rekap', ['tanggal_mulai' => '2026-12-02']))
            ->assertOk()
            ->assertSee('Mulai 02-12-2026')
            ->assertSee('Tamu Awal Desember')
            ->assertSee('Tamu Pertengahan Desember')
            ->assertDontSee('Tamu November');

        // Filter tanggal_selesai saja
        $this->withSession(['admin_login' => true])
            ->get(route('admin.rekap', ['tanggal_selesai' => '2026-12-02']))
            ->assertOk()
            ->assertSee('Sampai 02-12-2026')
            ->assertSee('Tamu November')
            ->assertSee('Tamu Awal Desember')
            ->assertDontSee('Tamu Pertengahan Desember');
    }

    public function test_rekap_rejects_inverted_date_range()
    {
        $params = [
            'tanggal_mulai' => '2026-12-10',
            'tanggal_selesai' => '2026-12-01',
        ];

        $this->withSession(['admin_login' => true])
            ->get(route('admin.rekap', $params))
            ->assertOk()
            ->assertSee('Tanggal selesai tidak boleh lebih awal dari tanggal mulai.');

        $this->withSession(['admin_login' => true])
            ->get(route('admin.rekap.pdf', $params))
            ->assertRedirect(route('admin.rekap', $params))
            ->assertSessionHas('error');

        $this->withSession(['admin_login' => true])
            ->get(route('admin.rekap.csv', $params))
            ->assertRedirect(route('admin.rekap', $params))
            ->assertSessionHas('error');
    }

    public function test_download_csv_respects_date_range_and_formats_csv_properly()
    {
        $this->createVisit(['nama' => 'Tamu Lama'], ['tanggal' => '2026-11-20']);
        $this->createVisit(
            ['nama' => 'Budi Santoso', 'instansi' => '=Dinas Pendidikan', 'no_hp' => '08123456789'],
            ['tanggal' => '2026-12-03', 'jam_registrasi' => '10:15:00', 'keperluan' => 'Audiensi', 'tujuan' => 'Komisi IV', 'pihak_ditemui' => 'Ketua Komisi', 'status' => 'Terlaksana']
        );

        $response = $this->withSession(['admin_login' => true])
            ->get(route('admin.rekap.csv', [
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-05',
            ]));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));
        $this->assertStringContainsString(
            'Rekap-Kunjungan-Tamu-DPRD-Kota-Bogor-2026-12-01-sd-2026-12-05.csv',
            $response->headers->get('content-disposition')
        );

        $csv = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('No,"Nama Tamu",Instansi,"No. HP",Tanggal,"Jam Registrasi",Keperluan,Tujuan,"Pihak yang Ditemui",Status', $csv);
        $this->assertStringContainsString('Budi Santoso', $csv);
        $this->assertStringContainsString("'=Dinas Pendidikan", $csv);
        $this->assertStringContainsString('03-12-2026', $csv);
        $this->assertStringNotContainsString('Tamu Lama', $csv);
    }

    public function test_download_pdf_respects_date_range()
    {
        $this->createVisit(['nama' => 'Siti Aminah'], ['tanggal' => '2026-12-04']);

        $response = $this->withSession(['admin_login' => true])
            ->get(route('admin.rekap.pdf', [
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-04',
            ]));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', $response->headers->get('content-type'));
        $this->assertStringContainsString(
            'Rekap-Kunjungan-Tamu-DPRD-Kota-Bogor-2026-12-01-sd-2026-12-04.pdf',
            $response->headers->get('content-disposition')
        );
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }
}
