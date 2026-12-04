@extends('layouts.admin')

@section('title', 'Dokumentasi')
@section('description', 'Kelola foto dokumentasi kunjungan tamu DPRD Kota Bogor.')

@section('content')
@php
    $tanggalMulai = $tanggalMulai ?? request('tanggal_mulai');
    $tanggalSelesai = $tanggalSelesai ?? request('tanggal_selesai');
    $periodeLabel = $periodeLabel ?? 'Semua Periode';
    $errorMessage = session('error') ?? ($filterError ?? null);
    $hasFilter = filled($tanggalMulai) || filled($tanggalSelesai);
@endphp

<!-- PESAN BERHASIL -->
        @if(session('success'))

            <div class="success">
                {{ session('success') }}
            </div>

        @endif

        <!-- ERROR -->
        @if($errorMessage)

            <div class="error" role="alert">
                {{ $errorMessage }}
            </div>

        @endif

        @if(isset($errors) && $errors->any())

            <div class="error" role="alert">

                @foreach($errors->all() as $error)

                    <div>{{ $error }}</div>

                @endforeach

            </div>

        @endif

        <!-- FILTER RENTANG WAKTU & EXPORT -->
        @include('partials.report-date-filter', [
            'indexRoute' => 'admin.dokumentasi',
            'pdfRoute' => 'admin.dokumentasi.pdf',
            'csvRoute' => 'admin.dokumentasi.csv',
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
        ])

        <!-- FORM UPLOAD -->
        <div class="card">

            <h2>
                Tambah Dokumentasi
            </h2>

            <form
                action="{{ route('admin.dokumentasi.simpan') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf

                <div class="form-group">

                    <label>
                        Pilih Kunjungan *
                    </label>

                    <select name="kunjungan_id" required>

                        <option value="">
                            -- Pilih Kunjungan --
                        </option>

                        @foreach($kunjungans as $kunjungan)

                            <option value="{{ $kunjungan->id }}">

                                {{ $kunjungan->tamu->nama ?? '-' }}
                                -
                                {{ $kunjungan->tamu->instansi ?? '-' }}
                                -
                                {{ \Carbon\Carbon::parse($kunjungan->tanggal)->format('d-m-Y') }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="form-group">

                    <label>
                        Foto Dokumentasi *
                    </label>

                    <input
                        type="file"
                        name="foto"
                        accept="image/jpeg,image/png,image/webp"
                        required
                    >

                    <small style="display:block;margin-top:7px;color:#7b8998;">
                        Format JPG, JPEG, PNG, WEBP. Maksimal 5 MB.
                    </small>

                </div>

                <div class="form-group">

                    <label>
                        Keterangan Foto
                    </label>

                    <textarea
                        name="keterangan"
                        placeholder="Contoh: Dokumentasi kunjungan kerja dari Boash University."
                    ></textarea>

                </div>

                <button type="submit" class="btn">
                    + Upload Dokumentasi
                </button>

            </form>

        </div>

        <!-- DAFTAR DOKUMENTASI -->
        <div class="card">

            <div class="card-header">
                <div>
                    <h2>Dokumentasi Kunjungan</h2>
                    <span class="small">Periode: {{ $periodeLabel }}</span>
                </div>

                <span class="small">
                    Total {{ $dokumentasis->count() }} dokumentasi
                </span>
            </div>

            @if($dokumentasis->count() > 0)

                <div class="photo-grid">

                    @foreach($dokumentasis as $dokumentasi)

                        <div class="photo-card">

                            <img
                                src="{{ $dokumentasi->foto_url }}"
                                alt="Dokumentasi"
                            >

                            <div class="photo-info">

                                <h3>
                                    {{ $dokumentasi->kunjungan->tamu->nama ?? 'Tamu' }}
                                </h3>

                                <p>
                                    <strong>Instansi:</strong>
                                    {{ $dokumentasi->kunjungan->tamu->instansi ?? '-' }}
                                </p>

                                <p>
                                    <strong>Tanggal:</strong>
                                    {{ \Carbon\Carbon::parse($dokumentasi->kunjungan->tanggal)->format('d-m-Y') }}
                                </p>

                                @if($dokumentasi->keterangan)

                                    <p>
                                        {{ $dokumentasi->keterangan }}
                                    </p>

                                @endif

                                <small>
                                    Diupload:
                                    {{ $dokumentasi->created_at->format('d-m-Y H:i') }}
                                </small>

                                <form
                                    action="{{ route('admin.dokumentasi.hapus', $dokumentasi->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus foto ini?')"
                                >

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn-delete"
                                    >
                                        Hapus Foto
                                    </button>

                                </form>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="empty">
                    {{ $hasFilter
                        ? 'Tidak ada dokumentasi kunjungan pada periode yang dipilih.'
                        : 'Belum ada dokumentasi yang diupload.' }}
                </div>

            @endif

        </div>
@endsection
