<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Peralatan</title>
    <style>
        body { font-family: 'Arial', sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4F46E5; color: white; }
        .header { text-align: center; margin-bottom: 20px; }
        .date { text-align: right; font-size: 12px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Peminjaman Peralatan</h2>
        <h3>Inventaris Teva</h3>
    </div>
    <div class="date">
        Tanggal: {{ date('d/m/Y H:i:s') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Peralatan</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                     <td>{{ $item->peminjam->nama_peminjam }}</td>
                     <td>{{ $item->peralatan->nama_barang }}</td>
                     <td>{{ $item->tanggal_pinjam }}</td>
                     <td>{{ $item->tanggal_kembali ?? '-' }}</td>
                     <td>{{ ucfirst($item->status_peminjaman) }}</td>
             </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
