<?php

namespace App\Http\Controllers;

use App\Models\Dokumentasi;
use App\Models\Kunjungan;
use App\Support\ReportDateRange;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminDokumentasiController extends Controller
{
    /**
     * Menampilkan halaman dokumentasi
     */
    public function index(Request $request)
    {
        if (session('admin_login') !== true) {
            return redirect()->route('admin.login');
        }

        $filter = ReportDateRange::resolve($request);

        $kunjungans = Kunjungan::with('tamu')
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_registrasi', 'desc')
            ->get();

        $dokumentasis = $filter['error'] === null
            ? $this->getFilteredDokumentasis($filter['tanggalMulai'], $filter['tanggalSelesai'])
            : collect();

        // Menampilkan foto dari disk penyimpanan yang dikonfigurasi
        foreach ($dokumentasis as $dokumentasi) {
            $dokumentasi->foto_url = Storage::disk()
                ->url($dokumentasi->foto);
        }

        return view('admin.dokumentasi', [
            'kunjungans' => $kunjungans,
            'dokumentasis' => $dokumentasis,
            'tanggalMulai' => $filter['tanggalMulai'],
            'tanggalSelesai' => $filter['tanggalSelesai'],
            'periodeLabel' => $filter['periodeLabel'],
            'filterError' => $filter['error'],
        ]);
    }

    /**
     * Download laporan dokumentasi PDF
     */
    public function downloadPdf(Request $request)
    {
        if (session('admin_login') !== true) {
            return redirect()->route('admin.login');
        }

        $filter = ReportDateRange::resolve($request);

        if ($filter['error'] !== null) {
            return redirect()
                ->route('admin.dokumentasi', array_filter([
                    'tanggal_mulai' => $filter['tanggalMulai'],
                    'tanggal_selesai' => $filter['tanggalSelesai'],
                ]))
                ->with('error', $filter['error']);
        }

        $dokumentasis = $this->getFilteredDokumentasis(
            $filter['tanggalMulai'],
            $filter['tanggalSelesai']
        );

        foreach ($dokumentasis as $dokumentasi) {
            $dokumentasi->foto_data_uri = $this->resolvePdfImageDataUri($dokumentasi->foto);
        }

        $pdf = Pdf::loadView('admin.dokumentasi-pdf', [
            'dokumentasis' => $dokumentasis,
            'tanggalMulai' => $filter['tanggalMulai'],
            'tanggalSelesai' => $filter['tanggalSelesai'],
            'periodeLabel' => $filter['periodeLabel'],
        ])->setPaper('a4', 'landscape');

        return $pdf->download(
            ReportDateRange::buildFilename(
                'Rekap-Dokumentasi-Kunjungan-Tamu-DPRD-Kota-Bogor',
                $filter['tanggalMulai'],
                $filter['tanggalSelesai'],
                'pdf'
            )
        );
    }

    /**
     * Download laporan dokumentasi CSV
     */
    public function downloadCsv(Request $request)
    {
        if (session('admin_login') !== true) {
            return redirect()->route('admin.login');
        }

        $filter = ReportDateRange::resolve($request);

        if ($filter['error'] !== null) {
            return redirect()
                ->route('admin.dokumentasi', array_filter([
                    'tanggal_mulai' => $filter['tanggalMulai'],
                    'tanggal_selesai' => $filter['tanggalSelesai'],
                ]))
                ->with('error', $filter['error']);
        }

        $dokumentasis = $this->getFilteredDokumentasis(
            $filter['tanggalMulai'],
            $filter['tanggalSelesai']
        );

        $filename = ReportDateRange::buildFilename(
            'Rekap-Dokumentasi-Kunjungan-Tamu-DPRD-Kota-Bogor',
            $filter['tanggalMulai'],
            $filter['tanggalSelesai'],
            'csv'
        );

        return response()->streamDownload(function () use ($dokumentasis) {
            $handle = fopen('php://output', 'w');

            // BOM UTF-8 agar karakter terbaca benar saat dibuka di Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Nama Tamu',
                'Instansi',
                'No. HP',
                'Tanggal Kunjungan',
                'Tujuan',
                'Keperluan',
                'Keterangan',
                'Waktu Upload',
                'URL Foto',
            ]);

            foreach ($dokumentasis as $index => $dokumentasi) {
                $tanggalKunjungan = $dokumentasi->kunjungan && $dokumentasi->kunjungan->tanggal
                    ? Carbon::parse($dokumentasi->kunjungan->tanggal)->format('d-m-Y')
                    : '-';
                $waktuUpload = $dokumentasi->created_at
                    ? $dokumentasi->created_at->format('d-m-Y H:i')
                    : '-';
                $fotoUrl = $dokumentasi->foto
                    ? Storage::disk()->url($dokumentasi->foto)
                    : '-';

                fputcsv($handle, [
                    $index + 1,
                    ReportDateRange::sanitizeCsvCell($dokumentasi->kunjungan->tamu->nama ?? '-'),
                    ReportDateRange::sanitizeCsvCell($dokumentasi->kunjungan->tamu->instansi ?? '-'),
                    ReportDateRange::sanitizeCsvCell($dokumentasi->kunjungan->tamu->no_hp ?? '-'),
                    $tanggalKunjungan,
                    ReportDateRange::sanitizeCsvCell($dokumentasi->kunjungan->tujuan ?? '-'),
                    ReportDateRange::sanitizeCsvCell($dokumentasi->kunjungan->keperluan ?? '-'),
                    ReportDateRange::sanitizeCsvCell($dokumentasi->keterangan ?? '-'),
                    $waktuUpload,
                    ReportDateRange::sanitizeCsvCell($fotoUrl),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Menyimpan foto dokumentasi
     */
    public function store(Request $request)
    {
        if (session('admin_login') !== true) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'kunjungan_id' => 'required|exists:kunjungans,id',
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'keterangan' => 'nullable|string|max:1000',
        ], [
            'kunjungan_id.required' => 'Kunjungan wajib dipilih.',
            'kunjungan_id.exists' => 'Kunjungan tidak ditemukan.',
            'foto.required' => 'Foto wajib dipilih.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        // Upload foto ke disk penyimpanan yang dikonfigurasi
        $path = $request->file('foto')->store(
            'dokumentasi'
        );

        if (!$path) {
            return back()->with(
                'error',
                'Foto gagal diupload.'
            );
        }

        try {
            // Menyimpan informasi foto ke database
            Dokumentasi::create([
                'kunjungan_id' => $request->kunjungan_id,
                'foto' => $path,
                'keterangan' => $request->keterangan,
            ]);
        } catch (\Throwable $e) {
            // Menghapus foto jika penyimpanan database gagal
            Storage::disk()->delete($path);

            throw $e;
        }

        return redirect()
            ->route('admin.dokumentasi')
            ->with('success', 'Foto dokumentasi berhasil diupload.');
    }

    /**
     * Menghapus foto dokumentasi
     */
    public function destroy($id)
    {
        if (session('admin_login') !== true) {
            return redirect()->route('admin.login');
        }

        $dokumentasi = Dokumentasi::findOrFail($id);

        // Menghapus foto dari disk penyimpanan yang dikonfigurasi
        if ($dokumentasi->foto) {
            Storage::disk()->delete($dokumentasi->foto);
        }

        // Menghapus data dokumentasi dari database
        $dokumentasi->delete();

        return redirect()
            ->route('admin.dokumentasi')
            ->with('success', 'Foto dokumentasi berhasil dihapus.');
    }

    private function getFilteredDokumentasis(?string $tanggalMulai, ?string $tanggalSelesai)
    {
        $query = Dokumentasi::with('kunjungan.tamu');

        if ($tanggalMulai !== null || $tanggalSelesai !== null) {
            $query->whereHas('kunjungan', function ($q) use ($tanggalMulai, $tanggalSelesai) {
                if ($tanggalMulai !== null) {
                    $q->whereDate('tanggal', '>=', $tanggalMulai);
                }

                if ($tanggalSelesai !== null) {
                    $q->whereDate('tanggal', '<=', $tanggalSelesai);
                }
            });
        }

        return $query->latest()->get();
    }

    private function resolvePdfImageDataUri(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        try {
            if (!Storage::disk()->exists($path)) {
                return null;
            }

            $contents = Storage::disk()->get($path);
        } catch (\Throwable $e) {
            return null;
        }

        if (!$contents) {
            return null;
        }

        $mime = null;
        if (class_exists(\finfo::class)) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->buffer($contents) ?: null;
        }

        if (!$mime) {
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            $mimeMap = [
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'gif' => 'image/gif',
            ];
            $mime = $mimeMap[$ext] ?? null;
        }

        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/gif'], true)) {
            return null;
        }

        return 'data:' . $mime . ';base64,' . base64_encode($contents);
    }
}
