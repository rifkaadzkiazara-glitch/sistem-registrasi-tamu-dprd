<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use App\Models\Kunjungan;
use App\Support\ReportDateRange;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    // Menampilkan halaman login
    public function login()
    {
        if (session('admin_login') === true) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    // Memproses login admin
    public function prosesLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $email = 'admin@dprd.go.id';
        $password = 'admin123';

        if (
            $request->email === $email &&
            $request->password === $password
        ) {
            $request->session()->regenerate();
            $request->session()->put('admin_login', true);

            return redirect()
                ->route('admin.dashboard')
                ->with('success', 'Berhasil login.');
        }

        return back()
            ->with('error', 'Email atau password salah.')
            ->withInput($request->only('email'));
    }

    // Menampilkan dashboard
    public function dashboard()
    {
        if (session('admin_login') !== true) {
            return redirect()->route('admin.login');
        }

        $totalTamu = Tamu::count();

        $totalTamuHariIni = Tamu::whereDate(
            'created_at',
            today()
        )->count();

        $kunjunganTerdaftar = Kunjungan::where(
            'status',
            'Terdaftar'
        )->count();

        $kunjunganTerlaksana = Kunjungan::where(
            'status',
            'Terlaksana'
        )->count();

        $kunjunganTerbaru = Kunjungan::with('tamu')
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_registrasi', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalTamu',
            'totalTamuHariIni',
            'kunjunganTerdaftar',
            'kunjunganTerlaksana',
            'kunjunganTerbaru'
        ));
    }

    // Menampilkan rekap kunjungan
    public function rekap(Request $request)
    {
        if (session('admin_login') !== true) {
            return redirect()->route('admin.login');
        }

        $filter = ReportDateRange::resolve($request);
        $kunjungans = $filter['error'] === null
            ? $this->getRekapKunjungans($filter['tanggalMulai'], $filter['tanggalSelesai'])
            : collect();

        return view('admin.rekap', [
            'kunjungans' => $kunjungans,
            'tanggalMulai' => $filter['tanggalMulai'],
            'tanggalSelesai' => $filter['tanggalSelesai'],
            'periodeLabel' => $filter['periodeLabel'],
            'filterError' => $filter['error'],
        ]);
    }

    // Download rekap PDF
    public function downloadRekapPdf(Request $request)
    {
        if (session('admin_login') !== true) {
            return redirect()->route('admin.login');
        }

        $filter = ReportDateRange::resolve($request);

        if ($filter['error'] !== null) {
            return redirect()
                ->route('admin.rekap', array_filter([
                    'tanggal_mulai' => $filter['tanggalMulai'],
                    'tanggal_selesai' => $filter['tanggalSelesai'],
                ]))
                ->with('error', $filter['error']);
        }

        $kunjungans = $this->getRekapKunjungans(
            $filter['tanggalMulai'],
            $filter['tanggalSelesai']
        );

        $pdf = Pdf::loadView('admin.rekap-pdf', [
            'kunjungans' => $kunjungans,
            'tanggalMulai' => $filter['tanggalMulai'],
            'tanggalSelesai' => $filter['tanggalSelesai'],
            'periodeLabel' => $filter['periodeLabel'],
        ])->setPaper('a4', 'landscape');

        return $pdf->download(
            ReportDateRange::buildFilename(
                'Rekap-Kunjungan-Tamu-DPRD-Kota-Bogor',
                $filter['tanggalMulai'],
                $filter['tanggalSelesai'],
                'pdf'
            )
        );
    }

    // Download rekap CSV
    public function downloadRekapCsv(Request $request)
    {
        if (session('admin_login') !== true) {
            return redirect()->route('admin.login');
        }

        $filter = ReportDateRange::resolve($request);

        if ($filter['error'] !== null) {
            return redirect()
                ->route('admin.rekap', array_filter([
                    'tanggal_mulai' => $filter['tanggalMulai'],
                    'tanggal_selesai' => $filter['tanggalSelesai'],
                ]))
                ->with('error', $filter['error']);
        }

        $kunjungans = $this->getRekapKunjungans(
            $filter['tanggalMulai'],
            $filter['tanggalSelesai']
        );

        $filename = ReportDateRange::buildFilename(
            'Rekap-Kunjungan-Tamu-DPRD-Kota-Bogor',
            $filter['tanggalMulai'],
            $filter['tanggalSelesai'],
            'csv'
        );

        return response()->streamDownload(function () use ($kunjungans) {
            $handle = fopen('php://output', 'w');

            // BOM UTF-8 agar karakter terbaca benar saat dibuka di Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Nama Tamu',
                'Instansi',
                'No. HP',
                'Tanggal',
                'Jam Registrasi',
                'Keperluan',
                'Tujuan',
                'Pihak yang Ditemui',
                'Status',
            ]);

            foreach ($kunjungans as $index => $kunjungan) {
                $tanggal = $kunjungan->tanggal
                    ? Carbon::parse($kunjungan->tanggal)->format('d-m-Y')
                    : '-';

                fputcsv($handle, [
                    $index + 1,
                    ReportDateRange::sanitizeCsvCell($kunjungan->tamu->nama ?? '-'),
                    ReportDateRange::sanitizeCsvCell($kunjungan->tamu->instansi ?? '-'),
                    ReportDateRange::sanitizeCsvCell($kunjungan->tamu->no_hp ?? '-'),
                    $tanggal,
                    ReportDateRange::sanitizeCsvCell($kunjungan->jam_registrasi ?? '-'),
                    ReportDateRange::sanitizeCsvCell($kunjungan->keperluan ?? '-'),
                    ReportDateRange::sanitizeCsvCell($kunjungan->tujuan ?? '-'),
                    ReportDateRange::sanitizeCsvCell($kunjungan->pihak_ditemui ?? '-'),
                    ReportDateRange::sanitizeCsvCell($kunjungan->status ?? 'Terdaftar'),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function getRekapKunjungans(?string $tanggalMulai, ?string $tanggalSelesai)
    {
        $query = Kunjungan::with('tamu');

        if ($tanggalMulai !== null) {
            $query->whereDate('tanggal', '>=', $tanggalMulai);
        }

        if ($tanggalSelesai !== null) {
            $query->whereDate('tanggal', '<=', $tanggalSelesai);
        }

        return $query
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_registrasi', 'desc')
            ->get();
    }

    // Logout admin
    public function logout(Request $request)
    {
        $request->session()->forget('admin_login');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('success', 'Berhasil logout.');
    }
}
