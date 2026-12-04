@extends('layouts.public')

@section('title', 'Login Admin - DPRD Kota Bogor')
@section('page-style', 'admin-login')

@section('content')
<div class="login-wrapper">

    <div class="login-card">

        <!-- LOGO DPRD KOTA BOGOR -->
        <img
            src="{{ asset('images/logo-dprd.jpg') }}"
            alt="Logo DPRD Kota Bogor"
            class="logo brand-logo"
        >

        <h1>Login Admin</h1>

        <div class="subtitle">
            Sistem Registrasi dan Dokumentasi<br>
            Kunjungan Tamu DPRD Kota Bogor
        </div>

        {{-- Pesan error validasi --}}
        @if($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Pesan login gagal --}}
        @if(session('error'))
            <div class="error">
                {{ session('error') }}
            </div>
        @endif

        {{-- Pesan berhasil --}}
        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.login.proses') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email admin"
                    value="{{ old('email', 'admin@dprd.go.id') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="input-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >

                    <button
                        type="button"
                        class="eye-button"
                        onclick="togglePassword()"
                        aria-label="Tampilkan password"
                    >
                        <svg
                            id="eyeIcon"
                            class="eye-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M2 12C2 12 5.5 5 12 5C18.5 5 22 12 22 12C22 12 18.5 19 12 19C5.5 19 2 12 2 12Z"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />

                            <circle
                                cx="12"
                                cy="12"
                                r="3"
                                stroke="currentColor"
                                stroke-width="2"
                            />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-login">
                Masuk ke Dashboard
            </button>

        </form>

        <a href="{{ route('home') }}" class="back">
            ← Kembali ke halaman utama
        </a>

    </div>

    <div class="footer">
        DPRD Kota Bogor
    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if (password.type === 'password') {
            password.type = 'text';

            eyeIcon.innerHTML = `
                <path
                    d="M2 12C2 12 5.5 5 12 5C18.5 5 22 12 22 12C22 12 18.5 19 12 19C5.5 19 2 12 2 12Z"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />
                <circle
                    cx="12"
                    cy="12"
                    r="3"
                    stroke="currentColor"
                    stroke-width="2"
                />
                <line
                    x1="4"
                    y1="4"
                    x2="20"
                    y2="20"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                />
            `;
        } else {
            password.type = 'password';

            eyeIcon.innerHTML = `
                <path
                    d="M2 12C2 12 5.5 5 12 5C18.5 5 22 12 22 12C22 12 18.5 19 12 19C5.5 19 2 12 2 12Z"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />
                <circle
                    cx="12"
                    cy="12"
                    r="3"
                    stroke="currentColor"
                    stroke-width="2"
                />
            `;
        }
    }
</script>
@endsection
