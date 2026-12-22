@extends('layouts.admin')

@section('title', 'Data Kunjungan')
@section('description', 'Daftar seluruh kunjungan tamu DPRD Kota Bogor.')

@section('content')
@if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="box">

            <div class="box-header">
                <h2>Daftar Kunjungan</h2>
            </div>

            <!-- FILTER -->
            <form method="GET"
                  action="{{ route('admin.kunjungan') }}"
                  class="filter">

                <input
                    type="text"
                    name="search"
                    placeholder="Cari nama atau instansi..."
                    value="{{ request('search') }}"
                >

                <select name="status">

                    <option value="">
                        Semua Status
                    </option>

                    <option
                        value="Terdaftar"
                        {{ request('status') == 'Terdaftar' ? 'selected' : '' }}
                    >
                        Terdaftar
                    </option>

                    <option
                        value="Terlaksana"
                        {{ request('status') == 'Terlaksana' ? 'selected' : '' }}
                    >
                        Terlaksana
                    </option>

                </select>

                <input
                    type="date"
                    name="tanggal"
                    value="{{ request('tanggal') }}"
                >

                <button type="submit" class="btn">
                    Cari
                </button>

                <a
                    href="{{ route('admin.kunjungan') }}"
                    class="btn btn-reset"
                    style="text-decoration:none;"
                >
                    Reset
                </a>

            </form>

            <!-- TABLE -->
            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Tamu</th>
                            <th>Instansi</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Tujuan</th>
                            <th>Pihak Ditemui</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($kunjungans as $index => $kunjungan)

                            <tr>

                                <td>
                                    {{ $index + 1 }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $kunjungan->tamu->nama ?? '-' }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $kunjungan->tamu->instansi ?? '-' }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($kunjungan->tanggal)->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ $kunjungan->jam_registrasi }}
                                </td>

                                <td>
                                    {{ $kunjungan->tujuan }}
                                </td>

                                <td>
                                    {{ $kunjungan->pihak_ditemui ?? '-' }}
                                </td>

                                <td>

                                    @if($kunjungan->status == 'Terlaksana')

                                        <span class="status terlaksana">
                                            Terlaksana
                                        </span>

                                    @else

                                        <span class="status terdaftar">
                                            Terdaftar
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    @if($kunjungan->status == 'Terdaftar')

                                        <form
                                            method="POST"
                                            action="{{ route('admin.kunjungan.terlaksana', $kunjungan->id) }}"
                                        >

                                            @csrf

                                            <input
                                                type="hidden"
                                                name="jam_datang"
                                                value="{{ date('H:i') }}"
                                            >

                                            <button
                                                type="submit"
                                                class="btn-success"
                                            >
                                                Tandai Selesai
                                            </button>

                                        </form>

                                    @else

                                        <span style="color:#16804b;font-size:11px;">
                                            Selesai
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="empty">
                                    Belum ada data kunjungan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
@endsection
