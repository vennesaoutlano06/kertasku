@extends('layouts.app')

@section('title', 'Saldo Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Saldo Saya</h4>
    <a href="{{ route('penarikan.index') }}" class="btn btn-success">Tarik Saldo</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="text-muted small">Saldo saat ini</div>
        <div class="display-6 fw-bold text-success">Rp {{ number_format($saldo, 0, ',', '.') }}</div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Riwayat Mutasi Saldo</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Keterangan</th>
                    <th>Tipe</th>
                    <th class="text-end">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mutasi as $m)
                    <tr>
                        <td>{{ $m->tanggal->format('d-m-Y') }}</td>
                        <td>{{ $m->keterangan ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $m->tipe === 'masuk' ? 'success' : 'danger' }}">
                                {{ ucfirst($m->tipe) }}
                            </span>
                        </td>
                        <td class="text-end {{ $m->tipe === 'masuk' ? 'text-success' : 'text-danger' }}">
                            {{ $m->tipe === 'masuk' ? '+' : '-' }} Rp {{ number_format($m->jumlah, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada mutasi saldo.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $mutasi->links('pagination::bootstrap-5') }}
</div>
@endsection
