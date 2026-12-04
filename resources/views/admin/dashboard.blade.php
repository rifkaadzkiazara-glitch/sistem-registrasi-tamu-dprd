@extends('layouts.admin')

@section('title', 'Dashboard')
@section('description', 'Selamat datang di Sistem Registrasi Tamu DPRD Kota Bogor.')

@section('content')
<!-- STATISTIK -->
        <div class="cards">

            <div class="card">
                <div class="card-title">Total Tamu</div>
                <div class="card-number">{{ $totalTamu }}</div>
                <div class="card-description">Seluruh tamu yang terdaftar</div>
            </div>

            <div class="card">
                <div class="card-title">Tamu Hari Ini</div>
                <div class="card-number">{{ $totalTamuHariIni }}</div>
                <div class="card-description">Kunjungan hari ini</div>
            </div>

            <div class="card">
                <div class="card-title">Masih Terdaftar</div>
                <div class="card-number">{{ $kunjunganTerdaftar }}</div>
                <div class="card-description">Belum ditandai terlaksana</div>
            </div>

            <div class="card">
                <div class="card-title">Kunjungan Terlaksana</div>
                <div class="card-number">{{ $kunjunganTerlaksana }}</div>
                <div class="card-description">Kunjungan yang sudah selesai</div>
            </div>

        </div>

        <!-- FITUR REKAP KUNJUNGAN -->
        <div class="rekap-actions">

            <a href="{{ route('admin.rekap') }}"
               class="rekap-btn btn-rekap">
                Lihat Rekap Kunjungan
            </a>

            <a href="{{ route('admin.rekap.pdf') }}"
               class="rekap-btn btn-pdf">
                Download Rekap PDF
            </a>

        </div>

        <!-- KUNJUNGAN TERBARU -->
        <div class="section">

            <div class="section-header">
                <h2>Kunjungan Terbaru</h2>

                <a href="{{ route('admin.kunjungan') }}">
                    Lihat Semua
                </a>
            </div>

            @if($kunjunganTerbaru->count() > 0)

                <div class="table-wrapper">

                    <table>
                        <thead>
                            <tr>
                                <th>Nama Tamu</th>
                                <th>Instansi</th>
                                <th>Tanggal</th>
                                <th>Tujuan</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($kunjunganTerbaru as $kunjungan)
                                <tr>
                                    <td>
                                        {{ $kunjungan->tamu->nama ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $kunjungan->tamu->instansi ?? '-' }}
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($kunjungan->tanggal)->format('d-m-Y') }}
                                    </td>

                                    <td>
                                        {{ $kunjungan->tujuan ?? '-' }}
                                    </td>

                                    <td>
                                        @if($kunjungan->status == 'Terlaksana')
                                            <span class="status terlaksana">
                                                Terlaksana
                                            </span>
                                        @else
                                            <span class="status terdaftar">
                                                {{ $kunjungan->status ?? 'Terdaftar' }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>

            @else

                <div class="empty">
                    Belum ada data kunjungan.
                </div>

            @endif

        </div>
@endsection
