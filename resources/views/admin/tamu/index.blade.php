@extends('layouts.admin')

@section('title', 'Data Tamu')
@section('description', 'Daftar seluruh tamu yang melakukan registrasi kunjungan.')

@section('content')
<div class="card">

            <div class="card-header">

                <h2>Daftar Tamu</h2>

                <form action="{{ route('admin.tamu') }}" method="GET" class="search-form">

                    <input
                        type="text"
                        name="search"
                        placeholder="Cari nama, instansi, atau nomor HP..."
                        value="{{ $search }}"
                    >

                    <button type="submit" class="btn-search">
                        Cari
                    </button>

                </form>

            </div>


            @if(session('success'))

                <div class="alert">
                    {{ session('success') }}
                </div>

            @endif


            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Nama Tamu</th>
                            <th>No. HP</th>
                            <th>Instansi</th>
                            <th>Alamat</th>
                            <th>Jumlah Kunjungan</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                    @forelse($tamus as $index => $tamu)

                        <tr>

                            <td>
                                {{ $index + 1 }}
                            </td>

                            <td>
                                <div class="name">
                                    {{ $tamu->nama }}
                                </div>
                            </td>

                            <td>
                                {{ $tamu->no_hp }}
                            </td>

                            <td>
                                {{ $tamu->instansi }}
                            </td>

                            <td>
                                {{ $tamu->alamat ?? '-' }}
                            </td>

                            <td>
                                <span class="badge">
                                    {{ $tamu->kunjungans_count }} kali
                                </span>
                            </td>

                            <td>

                                <form
                                    action="{{ route('admin.tamu.hapus', $tamu->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data tamu ini?')"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="empty">
                                Belum ada data tamu.
                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        <a href="{{ route('admin.dashboard') }}" class="back">
            ← Kembali ke Dashboard
        </a>
@endsection
