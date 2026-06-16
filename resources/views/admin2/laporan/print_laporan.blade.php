<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pengaduan MBG</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .header{
            text-align:center;
            margin-bottom:20px;
        }

        .header h2{
            margin:0;
        }

        .header p{
            margin:5px 0;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th,
        table td{
            border:1px solid #000;
            padding:6px;
            font-size:11px;
        }

        table th{
            background:#f2f2f2;
        }

        .footer{
            margin-top:40px;
            text-align:right;
        }
    </style>

</head>
<body>
    <div class="header">
        <h2>LAPORAN PENGADUAN KUALITAS MBG</h2>
        <p>Sistem Informasi Layanan Pengaduan Kualitas Program MBG</p>
        <hr>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">Tanggal</th>
                <th width="15%">Pelapor</th>
                <th width="15%">Lokasi</th>
                <th width="15%">Kategori</th>
                <th width="23%">Deskripsi</th>
                <th width="15%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporan as $key => $item)
                <tr>
                    <td align="center">{{ $key + 1 }}</td>
                    <td>{{ $item->tgl_pengaduan }}</td>
                    <td>{{ $item->nama_pelapor }}</td>
                    <td>{{ $item->nama_lokasi }}</td>
                    <td>{{ $item->nama_kategori }}</td>
                    <td>{{ $item->deskripsi }}</td>
                    <td>
                        @if($item->status == 'menunggu_ditinjau' || $item->status == 'Baru')
                            Baru
                        @elseif($item->status == 'proses_ditinjau')
                            Proses Ditinjau
                        @elseif($item->status == 'selesai_ditinjau')
                            Selesai
                        @else
                            {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" align="center">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Kraksaan, {{ date('d F Y') }}</p>
        <br><br><br>
        <p><strong>Petugas</strong></p>
    </div>

</body>
</html>