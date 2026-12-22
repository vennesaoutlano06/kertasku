@extends('jenis-kertas.layout')

@section('judul', 'Form Jenis Kertas')

@section('isi')
    <h1 class="h3 text-success fw-bold mb-3">{{ $jenisKertas->exists ? 'Ubah jenis kertas' : 'Tambah jenis kertas' }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $pesan) <li>{{ $pesan }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $jenisKertas->exists ? route('jenis-kertas.update', $jenisKertas) : route('jenis-kertas.store') }}">
        @csrf
        @if ($jenisKertas->exists) @method('PUT') @endif

        <label for="nama" class="form-label">Nama</label>
        <input id="nama" name="nama" maxlength="100" class="form-control mb-3" value="{{ old('nama', $jenisKertas->nama) }}">

        <label for="harga" class="form-label">Harga per kg (Rp)</label>
        <input id="harga" name="harga_per_kg" type="number" class="form-control mb-3" value="{{ old('harga_per_kg', $jenisKertas->harga_per_kg) }}">

        <label for="keterangan" class="form-label">Keterangan (boleh kosong)</label>
        <textarea id="keterangan" name="keterangan" class="form-control mb-3">{{ old('keterangan', $jenisKertas->keterangan) }}</textarea>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('jenis-kertas.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
@endsection
