<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Dokumentasi Kunjungan Tamu DPRD Kota Bogor</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #173b68;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0 0 5px;
            font-size: 17px;
            color: #173b68;
        }

        .header h3 {
            margin: 0 0 5px;
            font-size: 13px;
        }

        .header p {
            margin: 0;
            font-size: 10px;
        }

        .info {
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #555;
            padding: 7px 6px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #173b68;
            color: white;
            text-align: center;
            font-size: 9px;
        }

        td {
            font-size: 9px;
        }

        .center {
            text-align: center;
        }

        .photo-cell {
            text-align: center;
            vertical-align: middle;
        }

        .photo-thumb {
            max-width: 115px;
            max-height: 82px;
            border: 1px solid #ccc;
        }

        .photo-fallback {
            color: #666;
            font-style: italic;
            font-size: 8px;
        }

        .empty {
            text-align: center;
            padding: 15px;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9px;
        }
    </style>
</head>

<body>

    <div class="header">
        <img src="data:image/jpeg;base64,{{ base64_encode(file_get_contents(public_path('images/logo-dprd.jpg'))) }}" alt="Logo DPRD Kota Bogor" width="64" height="64" style="margin-bottom: 8px;">
        <h2>DEWAN PERWAKILAN RAKYAT DAERAH</h2>
        <h3>KOTA BOGOR</h3>
        <p>LAPORAN DOKUMENTASI KUNJUNGAN TAMU</p>
    </div>

    <div class="info">
        <strong>Periode:</strong>
        {{ $periodeLabel ?? 'Semua Periode' }}
        <br>
        <strong>Total Dokumentasi:</strong>
        {{ $dokumentasis->count() }} dokumentasi
        <br>
        <strong>Tanggal Cetak:</strong>
        {{ date('d-m-Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="18%">Foto</th>
                <th width="14%">Nama Tamu</th>
                <th width="13%">Instansi</th>
                <th width="10%">Tanggal Kunjungan</th>
                <th width="12%">Tujuan</th>
                <th width="19%">Keterangan</th>
                <th width="10%">Waktu Upload</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($dokumentasis as $dokumentasi)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td class="photo-cell">
                        @if(!empty($dokumentasi->foto_data_uri))
                            <img src="{{ $dokumentasi->foto_data_uri }}" alt="Foto Dokumentasi" class="photo-thumb">
                        @else
                            <span class="photo-fallback">Foto tidak tersedia di PDF</span>
                        @endif
                    </td>
                    <td>{{ $dokumentasi->kunjungan->tamu->nama ?? '-' }}</td>
                    <td>{{ $dokumentasi->kunjungan->tamu->instansi ?? '-' }}</td>
                    <td class="center">
                        {{ $dokumentasi->kunjungan && $dokumentasi->kunjungan->tanggal
                            ? \Carbon\Carbon::parse($dokumentasi->kunjungan->tanggal)->format('d-m-Y')
                            : '-' }}
                    </td>
                    <td>{{ $dokumentasi->kunjungan->tujuan ?? '-' }}</td>
                    <td>{{ $dokumentasi->keterangan ?? '-' }}</td>
                    <td class="center">
                        {{ $dokumentasi->created_at
                            ? $dokumentasi->created_at->format('d-m-Y H:i')
                            : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty">
                        Belum ada data dokumentasi kunjungan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini merupakan hasil laporan dokumentasi kunjungan tamu
        pada Sistem Registrasi Tamu DPRD Kota Bogor.
    </div>

</body>
</html>
