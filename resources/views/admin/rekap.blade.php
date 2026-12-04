@extends('layouts.admin')

@section('title', 'Rekap Kunjungan')
@section('description', 'Daftar seluruh data kunjungan tamu yang telah terdaftar dalam sistem.')

@section('content')
@php
    $tanggalMulai = $tanggalMulai ?? request('tanggal_mulai');
    $tanggalSelesai = $tanggalSelesai ?? request('tanggal_selesai');
    $periodeLabel = $periodeLabel ?? 'Semua Periode';
    $errorMessage = session('error') ?? ($filterError ?? null);
    $hasFilter = filled($tanggalMulai) || filled($tanggalSelesai);
@endphp

@if($errorMessage)
    <div class="error" role="alert">
        {{ $errorMessage }}
    </div>
@endif

<!-- FILTER RENTANG WAKTU & EXPORT -->
@include('partials.report-date-filter', [
    'indexRoute' => 'admin.rekap',
    'pdfRoute' => 'admin.rekap.pdf',
    'csvRoute' => 'admin.rekap.csv',
    'tanggalMulai' => $tanggalMulai,
    'tanggalSelesai' => $tanggalSelesai,
])

        <!-- RINGKASAN DATA -->
        <div class="summary">

            <div class="summary-card">
                <div class="summary-icon">▤</div>
                <div>
                    <h3>Total Kunjungan</h3>
                    <strong>{{ $kunjungans->count() }}</strong>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">◷</div>
                <div>
                    <h3>Masih Terdaftar</h3>
                    <strong>
                        {{ $kunjungans->where('status', 'Terdaftar')->count() }}
                    </strong>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon">✓</div>
                <div>
                    <h3>Kunjungan Terlaksana</h3>
                    <strong>
                        {{ $kunjungans->where('status', 'Terlaksana')->count() }}
                    </strong>
                </div>
            </div>

        </div>

        <!-- TABEL REKAP -->
        <div class="table-section">

            <div class="table-heading">
                <div>
                    <h3>Daftar Data Kunjungan</h3>
                    <span class="small">Periode: {{ $periodeLabel }}</span>
                </div>

                <span>
                    Total {{ $kunjungans->count() }} data kunjungan
                </span>
            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th class="number">No</th>
                            <th>Nama Tamu</th>
                            <th>Instansi</th>
                            <th>No. HP</th>
                            <th>Tanggal</th>
                            <th>Jam Registrasi</th>
                            <th>Keperluan</th>
                            <th>Tujuan</th>
                            <th>Pihak yang Ditemui</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($kunjungans as $index => $kunjungan)

                            <tr>

                                <td class="number">
                                    {{ $index + 1 }}
                                </td>

                                <td>
                                    {{ $kunjungan->tamu->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $kunjungan->tamu->instansi ?? '-' }}
                                </td>

                                <td>
                                    {{ $kunjungan->tamu->no_hp ?? '-' }}
                                </td>

                                <td>
                                    {{ $kunjungan->tanggal
                                        ? \Carbon\Carbon::parse($kunjungan->tanggal)->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $kunjungan->jam_registrasi ?? '-' }}
                                </td>

                                <td>
                                    {{ $kunjungan->keperluan ?? '-' }}
                                </td>

                                <td>
                                    {{ $kunjungan->tujuan ?? '-' }}
                                </td>

                                <td>
                                    {{ $kunjungan->pihak_ditemui ?? '-' }}
                                </td>

                                <td>
                                    @if($kunjungan->status == 'Terlaksana')
                                        <span class="status status-selesai">
                                            Terlaksana
                                        </span>
                                    @else
                                        <span class="status status-terdaftar">
                                            {{ $kunjungan->status ?? 'Terdaftar' }}
                                        </span>
                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="10" class="empty">
                                    {{ $hasFilter
                                        ? 'Tidak ada data kunjungan tamu pada periode yang dipilih.'
                                        : 'Belum ada data kunjungan tamu.' }}
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <!-- FOOTER -->
        <div class="footer">
            © {{ date('Y') }} Sistem Registrasi dan Dokumentasi
            Kunjungan Tamu DPRD Kota Bogor
        </div>
@endsection
