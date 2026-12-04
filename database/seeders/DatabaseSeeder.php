<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        \Illuminate\Support\Facades\DB::transaction(function () {
            $samples = [
                ['Budi Santoso (Contoh)', '081200000001', 'Kelurahan Contoh', 'Audiensi pelayanan masyarakat', 'Komisi I', 'Terdaftar'],
                ['Siti Aminah (Contoh)', '081200000002', 'Komunitas Pendidikan Contoh', 'Diskusi fasilitas pendidikan', 'Komisi IV', 'Terlaksana'],
                ['Andi Pratama (Contoh)', '081200000003', 'Karang Taruna Contoh', 'Pengajuan kegiatan kepemudaan', 'Sekretariat DPRD', 'Terdaftar'],
            ];

            foreach ($samples as $index => [$nama, $noHp, $instansi, $keperluan, $tujuan, $status]) {
                $tamu = \App\Models\Tamu::firstOrCreate(
                    ['no_hp' => $noHp],
                    ['nama' => $nama, 'instansi' => $instansi, 'alamat' => 'Alamat contoh, Kota Bogor']
                );

                \App\Models\Kunjungan::firstOrCreate(
                    ['tamu_id' => $tamu->id, 'catatan' => 'Data contoh seed ' . ($index + 1)],
                    [
                        'tanggal' => today()->toDateString(),
                        'jam_registrasi' => '09:00:00',
                        'keperluan' => $keperluan,
                        'tujuan' => $tujuan,
                        'status' => $status,
                        'jam_datang' => $status === 'Terlaksana' ? '09:00:00' : null,
                        'jam_selesai' => $status === 'Terlaksana' ? '10:00:00' : null,
                    ]
                );
            }
        });
    }
}
