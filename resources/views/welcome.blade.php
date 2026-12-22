@extends('layouts.public')

@section('title', 'Registrasi Tamu - DPRD Kota Bogor')
@section('page-style', 'welcome')

@php
    $qrUrl = $qrUrl ?? \App\Support\RegistrasiQrCode::targetUrl(request());
    $qrCodeDataUri = $qrCodeDataUri ?? \App\Support\RegistrasiQrCode::dataUri($qrUrl);
@endphp

@section('content')
<!-- NAVBAR -->
    @include('partials.public-navbar')

    <!-- HERO -->
    <section class="hero">

        <div class="hero-container">

            <!-- BAGIAN KIRI -->
            <div>

                <div class="badge">
                    SISTEM REGISTRASI TAMU
                </div>

                <h1>
                    Selamat Datang di<br>
                    <span>DPRD Kota Bogor</span>
                </h1>

                <p class="hero-description">
                    Silakan melakukan registrasi kunjungan melalui sistem
                    sebelum memasuki area DPRD Kota Bogor. Proses registrasi
                    dilakukan secara mudah dan cepat melalui perangkat Anda.
                </p>

                <a href="{{ url('/registrasi') }}" class="button">
                    Mulai Registrasi →
                </a>

                <div class="info">

                    <div class="info-item">
                        <div class="info-icon">✓</div>
                        <div>
                            <strong>Praktis</strong>
                            <p>Registrasi online</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">⚡</div>
                        <div>
                            <strong>Cepat</strong>
                            <p>Proses sederhana</p>
                        </div>
                    </div>

                </div>

            </div>

            <!-- BAGIAN KANAN -->
            <div class="card">

                <div class="card-header">

                    <div class="card-icon">

                        <!-- QR CODE MENUJU FORM REGISTRASI (GENERATED LOKAL) -->
                        <a
                            href="{{ route('registrasi') }}"
                            title="Scan atau klik untuk membuka {{ $qrUrl }}"
                            aria-label="Buka halaman mulai registrasi"
                        >
                            <img
                                src="{{ $qrCodeDataUri }}"
                                alt="QR Code Registrasi Tamu DPRD Kota Bogor"
                                data-qr-url="{{ $qrUrl }}"
                            >
                        </a>

                    </div>

                    <h2>Registrasi Kunjungan</h2>

                    <p>
                        Scan QR Code berikut untuk langsung membuka
                        halaman formulir registrasi tamu.
                    </p>

                    <div class="qr-note">
                        Scan menggunakan kamera HP Anda
                    </div>

                </div>

                <div class="steps">

                    <div class="step">
                        <div class="number">1</div>
                        <p>Scan QR Code registrasi</p>
                    </div>

                    <div class="step">
                        <div class="number">2</div>
                        <p>Isi data diri dan tujuan kunjungan</p>
                    </div>

                    <div class="step">
                        <div class="number">3</div>
                        <p>Kirim data registrasi</p>
                    </div>

                    <div class="step">
                        <div class="number">4</div>
                        <p>Simpan nomor registrasi Anda</p>
                    </div>

                </div>

                <div class="admin-link">
                    <a href="{{ url('/admin/login') }}">
                        Akses Petugas / Admin →
                    </a>
                </div>

            </div>

        </div>

    </section>
@endsection
