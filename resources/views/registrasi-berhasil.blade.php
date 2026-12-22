@extends('layouts.public')

@section('title', 'Registrasi Berhasil - DPRD Kota Bogor')
@section('page-style', 'registrasi-berhasil')

@section('content')
<div class="card">
    <img class="brand-logo" src="{{ asset('images/logo-dprd.jpg') }}" alt="Logo DPRD Kota Bogor"  style="margin: 0 auto 20px;">

    <div class="success">
        ✓
    </div>

    <h1>Registrasi Berhasil</h1>

    <p class="description">
        Data kunjungan Anda telah berhasil dicatat.
        Silakan simpan nomor registrasi berikut.
    </p>


    <div class="registration-number">

        <p>Nomor Registrasi</p>

        <strong>
            REG-{{ date('Ymd', strtotime($kunjungan->tanggal)) }}-{{ str_pad($kunjungan->id, 4, '0', STR_PAD_LEFT) }}
        </strong>

    </div>


    <div class="detail">

        <div class="row">
            <span>Nama</span>
            <span>{{ $kunjungan->tamu->nama }}</span>
        </div>

        <div class="row">
            <span>Instansi</span>
            <span>{{ $kunjungan->tamu->instansi }}</span>
        </div>

        <div class="row">
            <span>Tanggal</span>
            <span>{{ date('d-m-Y', strtotime($kunjungan->tanggal)) }}</span>
        </div>

        <div class="row">
            <span>Tujuan</span>
            <span>{{ $kunjungan->tujuan }}</span>
        </div>

        <div class="row">
            <span>Status</span>
            <span>{{ $kunjungan->status }}</span>
        </div>

    </div>


    <a href="/" class="button">
        Kembali ke Halaman Utama
    </a>

</div>
@endsection
