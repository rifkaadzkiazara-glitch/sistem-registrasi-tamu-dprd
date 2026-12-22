@extends('layouts.public')

@section('title', 'Registrasi Kunjungan - DPRD Kota Bogor')
@section('page-style', 'registrasi')

@section('content')
@include('partials.public-navbar')


<div class="container">

    <div class="header">
        <h1>Form Registrasi Kunjungan</h1>

        <p>
            Silakan lengkapi data berikut untuk melakukan registrasi kunjungan.
        </p>
    </div>


    <div class="form-card">

        <form action="{{ route('registrasi.simpan') }}" method="POST">

            @csrf

            <h2 class="section-title">
                Data Tamu
            </h2>

            <div class="form-grid">

                <div class="form-group">
                    <label>
                        Nama Lengkap <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama lengkap"
                    >

                    @error('nama')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label>
                        Nomor HP <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="no_hp"
                        value="{{ old('no_hp') }}"
                        placeholder="Contoh: 08123456789"
                    >

                    @error('no_hp')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label>
                        Instansi / Organisasi <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="instansi"
                        value="{{ old('instansi') }}"
                        placeholder="Nama instansi atau organisasi"
                    >

                    @error('instansi')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label>
                        Alamat Instansi
                    </label>

                    <input
                        type="text"
                        name="alamat"
                        value="{{ old('alamat') }}"
                        placeholder="Alamat instansi"
                    >
                </div>

            </div>


            <h2 class="section-title" style="margin-top: 30px;">
                Informasi Kunjungan
            </h2>


            <div class="form-grid">

                <div class="form-group">
                    <label>
                        Tanggal Kunjungan <span>*</span>
                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        value="{{ old('tanggal', date('Y-m-d')) }}"
                    >

                    @error('tanggal')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label>
                        Jam Kunjungan <span>*</span>
                    </label>

                    <input
                        type="time"
                        name="jam_registrasi"
                        value="{{ old('jam_registrasi') }}"
                    >

                    @error('jam_registrasi')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label>
                        Tujuan Kunjungan <span>*</span>
                    </label>

                    <select name="tujuan">

                        <option value="">
                            -- Pilih Tujuan --
                        </option>

                        <option value="Rapat / Pertemuan">
                            Rapat / Pertemuan
                        </option>

                        <option value="Audiensi">
                            Audiensi
                        </option>

                        <option value="Konsultasi">
                            Konsultasi
                        </option>

                        <option value="Kunjungan Kerja">
                            Kunjungan Kerja
                        </option>

                        <option value="Keperluan Administrasi">
                            Keperluan Administrasi
                        </option>

                        <option value="Lainnya">
                            Lainnya
                        </option>

                    </select>

                    @error('tujuan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>


                <div class="form-group">
                    <label>
                        Pihak yang Ingin Ditemui
                    </label>

                    <input
                        type="text"
                        name="pihak_ditemui"
                        value="{{ old('pihak_ditemui') }}"
                        placeholder="Contoh: Sekretariat / Komisi I"
                    >
                </div>


                <div class="form-group full">
                    <label>
                        Keperluan Kunjungan <span>*</span>
                    </label>

                    <textarea
                        name="keperluan"
                        placeholder="Jelaskan keperluan kunjungan Anda"
                    >{{ old('keperluan') }}</textarea>

                    @error('keperluan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

            </div>


            <div class="note">
                Data yang Anda masukkan digunakan untuk keperluan
                registrasi dan pendataan kunjungan tamu DPRD Kota Bogor.
                Pastikan data yang diisi sudah benar.
            </div>


            <div class="button-area">

                <a href="/" class="back">
                    ← Kembali
                </a>

                <button type="submit" class="submit">
                    Kirim Registrasi
                </button>

            </div>

        </form>

    </div>

</div>
@endsection
