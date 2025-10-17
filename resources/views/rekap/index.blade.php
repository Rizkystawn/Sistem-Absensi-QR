<!DOCTYPE html>
<html>
<head>
    <title>Rekap Absensi QR</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #007BFF; color: white; }
    </style>
</head>
<body>
    <h1>📋 Rekap Absensi QR</h1>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kode QR</th>
                <th>Waktu Hadir</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->kode_qr }}</td>
                <td>{{ $item->waktu_hadir }}</td>
                <td>{{ $item->status }}</td>
            </tr>
            @empty
            <tr><td colspan="5">Belum ada data absensi</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
