
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Kunjungan Tamu DPRD Kota Bogor</title>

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
            padding: 7px 5px;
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
        <p>LAPORAN REKAPITULASI KUNJUNGAN TAMU</p>
    </div>

    <div class="info">
        <strong>Periode:</strong>
        {{ $periodeLabel ?? 'Semua Periode' }}
        <br>
        <strong>Total Kunjungan:</strong>
        {{ $kunjungans->count() }} kunjungan
        <br>
        <strong>Tanggal Cetak:</strong>
        {{ date('d-m-Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="12%">Nama Tamu</th>
                <th width="10%">Instansi</th>
                <th width="10%">No. HP</th>
                <th width="9%">Tanggal</th>
                <th width="8%">Jam</th>
                <th width="12%">Keperluan</th>
                <th width="10%">Tujuan</th>
                <th width="12%">Pihak yang Ditemui</th>
                <th width="9%">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($kunjungans as $kunjungan)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $kunjungan->tamu->nama ?? '-' }}</td>
                    <td>{{ $kunjungan->tamu->instansi ?? '-' }}</td>
                    <td>{{ $kunjungan->tamu->no_hp ?? '-' }}</td>
                    <td>{{ $kunjungan->tanggal ? \Carbon\Carbon::parse($kunjungan->tanggal)->format('d-m-Y') : '-' }}</td>
                    <td>{{ $kunjungan->jam_registrasi ?? '-' }}</td>
                    <td>{{ $kunjungan->keperluan ?? '-' }}</td>
                    <td>{{ $kunjungan->tujuan ?? '-' }}</td>
                    <td>{{ $kunjungan->pihak_ditemui ?? '-' }}</td>
                    <td>{{ $kunjungan->status ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="empty">
                        Belum ada data kunjungan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini merupakan hasil rekapitulasi data kunjungan tamu
        pada Sistem Registrasi Tamu DPRD Kota Bogor.
    </div>

</body>
</html>
