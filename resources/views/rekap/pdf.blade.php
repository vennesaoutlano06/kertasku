<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Pesanan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1f2933; }
        h1 { font-size: 16px; margin: 0 0 2px; color: #14532d; }
        .sub { color: #52606d; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #14532d; color: #fff; padding: 5px; text-align: left; }
        td { border-bottom: 1px solid #cbd5e1; padding: 4px 5px; }
        .total { margin-top: 10px; font-size: 11px; font-weight: bold; text-align: right; }
    </style>
</head>
<body>
    <h1>Rekap Pesanan Setoran KertasKu</h1>
    <div class="sub">
        Dicetak {{ now()->format('d/m/Y H:i') }}
        @if ($status) &bull; Status: {{ ucfirst($status) }} @endif
        @if ($dari) &bull; Dari: {{ $dari }} @endif
        @if ($sampai) &bull; Sampai: {{ $sampai }} @endif
    </div>
    <table>
        <thead>
            <tr><th>Kode</th><th>Tanggal</th><th>Customer</th><th>Metode</th><th>Area</th><th>Bahan</th><th>Berat (kg)</th><th>Taksiran</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse ($pesanan as $p)
                <tr>
                    <td>{{ $p->kode }}</td>
                    <td>{{ $p->created_at->format('d/m/Y') }}</td>
                    <td>{{ $p->nama_customer }}</td>
                    <td>{{ $p->metode }}</td>
                    <td>{{ $p->area }}</td>
                    <td>{{ $p->jenis_bahan }}</td>
                    <td>{{ $p->berat_teks }}</td>
                    <td>{{ $p->estimasi_rupiah }}</td>
                    <td>{{ ucfirst($p->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align:center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="total">Total taksiran nilai: {{ $total }}</div>
</body>
</html>
