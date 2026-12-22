@extends('layouts.app')

@section('title', 'Persetujuan Penarikan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Persetujuan Penarikan</h4>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-success">Dashboard</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Tanggal</th>
                    <th>Nasabah</th>
                    <th class="text-end">Jumlah</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penarikan as $p)
                    @php
                        $warna = [
                            'menunggu'  => 'warning text-dark',
                            'disetujui' => 'success',
                            'ditolak'   => 'danger',
                        ][$p->status] ?? 'secondary';
                    @endphp
                    <tr>
                        <td>{{ $p->id }}</td>
                        <td>{{ $p->tanggal->format('d-m-Y') }}</td>
                        <td>{{ $p->user->name ?? '-' }}</td>
                        <td class="text-end">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
                        <td><span class="badge bg-{{ $warna }}">{{ ucfirst($p->status) }}</span></td>
                        <td class="text-end">
                            @if ($p->status === 'menunggu')
                                <form action="{{ route('admin.penarikan.setujui', $p) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Setujui penarikan ini? Saldo user akan berkurang.')">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                </form>
                                <form action="{{ route('admin.penarikan.tolak', $p) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Tolak penarikan ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Tolak</button>
                                </form>
                            @else
                                <span class="text-muted small">Selesai</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada pengajuan penarikan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $penarikan->links('pagination::bootstrap-5') }}
</div>
@endsection
