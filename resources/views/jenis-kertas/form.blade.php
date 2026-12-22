<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Jenis Kertas - KertasKu</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 480px; margin: 32px auto; padding: 0 16px; }
        input, textarea { display: block; width: 100%; box-sizing: border-box; padding: 8px; margin: 4px 0 12px; }
        .gagal { color: #a11; }
    </style>
</head>
<body>
    <h1>{{ $jenisKertas->exists ? 'Ubah jenis kertas' : 'Tambah jenis kertas' }}</h1>

    @if ($errors->any())
        <ul class="gagal">
            @foreach ($errors->all() as $pesan) <li>{{ $pesan }}</li> @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ $jenisKertas->exists ? route('jenis-kertas.update', $jenisKertas) : route('jenis-kertas.store') }}">
        @csrf
        @if ($jenisKertas->exists) @method('PUT') @endif

        <label for="nama">Nama</label>
        <input id="nama" name="nama" maxlength="100" value="{{ old('nama', $jenisKertas->nama) }}">

        <label for="harga">Harga per kg (Rp)</label>
        <input id="harga" name="harga_per_kg" type="number" value="{{ old('harga_per_kg', $jenisKertas->harga_per_kg) }}">

        <label for="keterangan">Keterangan (boleh kosong)</label>
        <textarea id="keterangan" name="keterangan">{{ old('keterangan', $jenisKertas->keterangan) }}</textarea>

        <button type="submit">Simpan</button>
        <a href="{{ route('jenis-kertas.index') }}">Batal</a>
    </form>
</body>
</html>
