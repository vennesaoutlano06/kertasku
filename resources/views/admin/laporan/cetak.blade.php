<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #198754; padding: 6px; }
    </style>
</head>
<body>
    <table>
        <thead>
            <tr><th colspan="5">Laporan Setoran KertasKu ({{ $dari }} s.d. {{ $sampai }})</th></tr>
            <tr><th>No</th><th>Tanggal</th><th>Nasabah</th><th>Berat (kg)</th><th>Nilai (Rp)</th></tr>
        </thead>
        <tbody>
            @foreach ($setoran as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                    <td>{{ ltrim($item->user->name ?? '-', '=+@') }}</td>
                    <td>{{ $item->detail_sum_berat_aktual ?? 0 }}</td>
                    <td>{{ $item->total_nilai ?? 0 }}</td>
                </tr>
            @endforeach
            <tr>
                <th colspan="3">Total</th>
                <th>{{ $totalBerat }}</th>
                <th>{{ $totalNilai }}</th>
            </tr>
        </tbody>
    </table>
</body>
</html>
