<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jenis Kertas - KertasKu</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 760px; margin: 32px auto; padding: 0 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border-bottom: 1px solid #ccc; padding: 8px; text-align: left; }
        .angka { text-align: right; }
        .sukses { color: #176b2c; }
        .gagal { color: #a11; }
    </style>
</head>
<body>
    <h1>Jenis kertas dan harga</h1>

    @if (session('sukses')) <p class="sukses">{{ session('sukses') }}</p> @endif
    @if (session('gagal')) <p class="gagal">{{ session('gagal') }}</p> @endif

    <a href="{{ route('jenis-kertas.create') }}">Tambah jenis kertas</a>

    <table>
        <tr><th>Nama</th><th class="angka">Harga per kg</th><th>Keterangan</th><th>Aksi</th></tr>
        @forelse ($daftar as $item)
            <tr>
                <td>{{ $item->nama }}</td>
                <td class="angka">Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }}</td>
                <td>{{ $item->keterangan }}</td>
                <td>
                    <a href="{{ route('jenis-kertas.edit', $item) }}">Ubah</a>
                    <form action="{{ route('jenis-kertas.destroy', $item) }}" method="POST" style="display:inline"
                          onsubmit="return confirm('Hapus jenis kertas ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">Belum ada jenis kertas. Tambahkan yang pertama.</td></tr>
        @endforelse
    </table>
</body>
</html>
