@extends('jenis-kertas.layout')

@section('judul', 'Jenis Kertas')

@section('isi')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h3 text-success fw-bold m-0">Jenis kertas dan harga</h1>
        <a href="{{ route('jenis-kertas.create') }}" class="btn btn-success">Tambah jenis kertas</a>
    </div>

    @if (session('sukses')) <div class="alert alert-success">{{ session('sukses') }}</div> @endif
    @if (session('gagal')) <div class="alert alert-danger">{{ session('gagal') }}</div> @endif

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-success">
                <tr><th>Nama</th><th class="text-end">Harga per kg</th><th>Keterangan</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($daftar as $item)
                    <tr>
                        <td>{{ $item->nama }}</td>
                        <td class="text-end">Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }}</td>
                        <td>{{ $item->keterangan }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('jenis-kertas.edit', $item) }}" class="btn btn-sm btn-outline-success">Ubah</a>
                            <form action="{{ route('jenis-kertas.destroy', $item) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus jenis kertas ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada jenis kertas. Tambahkan yang pertama.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

<a href="{{ url('/admin/dashboard') }}" class="btn btn-sm btn-outline-success mb-3">&larr; Dashboard</a>
