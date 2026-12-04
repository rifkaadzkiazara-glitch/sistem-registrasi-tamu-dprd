<?php

namespace Tests\Feature;

use App\Models\Dokumentasi;
use App\Models\Kunjungan;
use App\Models\Tamu;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DokumentasiReportTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'filesystems.default' => 'public',
        ]);

        Storage::fake('public');

        DB::purge('sqlite');
        DB::reconnect('sqlite');

        Artisan::call('migrate');
    }

    private function createDokumentasi(
        array $tamuData,
        array $kunjunganData,
        array $dokumentasiData = []
    ): Dokumentasi {
        $tamu = Tamu::create(array_merge([
            'nama' => 'Tamu Uji',
            'no_hp' => '081234567890',
            'instansi' => 'Instansi Uji',
            'alamat' => 'Bogor',
        ], $tamuData));

        $kunjungan = Kunjungan::create(array_merge([
            'tamu_id' => $tamu->id,
            'tanggal' => '2026-12-04',
            'jam_registrasi' => '09:00:00',
            'keperluan' => 'Koordinasi',
            'tujuan' => 'Sekretariat',
            'pihak_ditemui' => 'Kepala Bagian',
            'status' => 'Terlaksana',
        ], $kunjunganData));

        $fotoPath = $dokumentasiData['foto'] ?? 'dokumentasi/foto-' . $kunjungan->id . '.png';

        if (!isset($dokumentasiData['skip_file'])) {
            // Minimal valid 1x1 PNG
            $pngBytes = base64_decode(
                'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='
            );
            Storage::disk()->put($fotoPath, $pngBytes);
        }

        return Dokumentasi::create([
            'kunjungan_id' => $kunjungan->id,
            'foto' => $fotoPath,
            'keterangan' => $dokumentasiData['keterangan'] ?? 'Foto kegiatan kunjungan',
        ]);
    }

    public function test_dokumentasi_and_exports_require_admin_session()
    {
        $this->get(route('admin.dokumentasi'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.dokumentasi.pdf'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.dokumentasi.csv'))->assertRedirect(route('admin.login'));
    }

    public function test_dokumentasi_filters_by_visit_date_range()
    {
        $this->createDokumentasi(['nama' => 'Tamu November'], ['tanggal' => '2026-11-25'], ['keterangan' => 'Foto Nov']);
        $this->createDokumentasi(['nama' => 'Tamu Awal Desember'], ['tanggal' => '2026-12-02'], ['keterangan' => 'Foto Des Awal']);
        $this->createDokumentasi(['nama' => 'Tamu Akhir Desember'], ['tanggal' => '2026-12-15'], ['keterangan' => 'Foto Des Akhir']);

        $this->withSession(['admin_login' => true])
            ->get(route('admin.dokumentasi'))
            ->assertOk()
            ->assertSee('Semua Periode')
            ->assertSee('Foto Nov')
            ->assertSee('Foto Des Awal')
            ->assertSee('Foto Des Akhir')
            ->assertSee('Download PDF')
            ->assertSee('Download CSV');

        $this->withSession(['admin_login' => true])
            ->get(route('admin.dokumentasi', [
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-05',
            ]))
            ->assertOk()
            ->assertSee('01-12-2026 s/d 05-12-2026')
            ->assertSee('Foto Des Awal')
            ->assertDontSee('Foto Nov')
            ->assertDontSee('Foto Des Akhir');
    }

    public function test_dokumentasi_rejects_inverted_date_range()
    {
        $params = [
            'tanggal_mulai' => '2026-12-10',
            'tanggal_selesai' => '2026-12-01',
        ];

        $this->withSession(['admin_login' => true])
            ->get(route('admin.dokumentasi', $params))
            ->assertOk()
            ->assertSee('Tanggal selesai tidak boleh lebih awal dari tanggal mulai.');

        $this->withSession(['admin_login' => true])
            ->get(route('admin.dokumentasi.pdf', $params))
            ->assertRedirect(route('admin.dokumentasi', $params))
            ->assertSessionHas('error');

        $this->withSession(['admin_login' => true])
            ->get(route('admin.dokumentasi.csv', $params))
            ->assertRedirect(route('admin.dokumentasi', $params))
            ->assertSessionHas('error');
    }

    public function test_download_dokumentasi_csv_respects_date_range()
    {
        $this->createDokumentasi(['nama' => 'Tamu Lama'], ['tanggal' => '2026-11-10'], ['keterangan' => 'Lama']);
        $this->createDokumentasi(
            ['nama' => 'Dina Lestari', 'instansi' => '=Kominfo Bogor', 'no_hp' => '08123456789'],
            ['tanggal' => '2026-12-03', 'tujuan' => 'Komisi I', 'keperluan' => 'Studi Banding'],
            ['keterangan' => 'Foto rapat bersama']
        );

        $response = $this->withSession(['admin_login' => true])
            ->get(route('admin.dokumentasi.csv', [
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-05',
            ]));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));
        $this->assertStringContainsString(
            'Rekap-Dokumentasi-Kunjungan-Tamu-DPRD-Kota-Bogor-2026-12-01-sd-2026-12-05.csv',
            $response->headers->get('content-disposition')
        );

        $csv = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('No,"Nama Tamu",Instansi,"No. HP","Tanggal Kunjungan",Tujuan,Keperluan,Keterangan,"Waktu Upload","URL Foto"', $csv);
        $this->assertStringContainsString('Dina Lestari', $csv);
        $this->assertStringContainsString("'=Kominfo Bogor", $csv);
        $this->assertStringContainsString('03-12-2026', $csv);
        $this->assertStringContainsString('Foto rapat bersama', $csv);
        $this->assertStringNotContainsString('Tamu Lama', $csv);
    }

    public function test_download_dokumentasi_pdf_respects_date_range_and_handles_missing_files()
    {
        $this->createDokumentasi(['nama' => 'Andi Wijaya'], ['tanggal' => '2026-12-04'], ['keterangan' => 'Ada foto']);
        $this->createDokumentasi(['nama' => 'Rina Putri'], ['tanggal' => '2026-12-04'], ['keterangan' => 'Tanpa file', 'skip_file' => true]);

        $response = $this->withSession(['admin_login' => true])
            ->get(route('admin.dokumentasi.pdf', [
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-04',
            ]));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', $response->headers->get('content-type'));
        $this->assertStringContainsString(
            'Rekap-Dokumentasi-Kunjungan-Tamu-DPRD-Kota-Bogor-2026-12-01-sd-2026-12-04.pdf',
            $response->headers->get('content-disposition')
        );
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }
}
