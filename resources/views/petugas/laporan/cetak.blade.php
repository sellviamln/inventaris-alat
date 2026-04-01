<!DOCTYPE html>
<html>
<head>
    <title>Laporan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid black; padding: 5px; text-align: center; }
        th { background: #eee; }
    </style>
</head>
<body>

<h3>Laporan Peminjaman & Pengembalian</h3>
<p>Periode: {{ $tanggal_awal }} s/d {{ $tanggal_akhir }}</p>

<h4>Data Peminjaman</h4>
<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Alat</th>
        <th>Tanggal Pinjam</th>
        <th>Status</th>
    </tr>
    @foreach($peminjaman as $item)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item->user->name }}</td>
        <td>{{ $item->alat->nama_alat }}</td>
        <td>{{ $item->tanggal_pinjam }}</td>
        <td>{{ $item->status }}</td>
    </tr>
    @endforeach
</table>

<h4>Data Pengembalian</h4>
<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Alat</th>
        <th>Tanggal Kembali</th>
        <th>Denda</th>
    </tr>
    @foreach($pengembalian as $item)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item->peminjaman->user->name }}</td>
        <td>{{ $item->peminjaman->alat->nama_alat }}</td>
        <td>{{ $item->tanggal_kembali }}</td>
        <td>Rp{{ number_format($item->denda,0,',','.') }}</td>
    </tr>
    @endforeach
</table>

</body>
</html>