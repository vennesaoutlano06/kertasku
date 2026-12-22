@extends('layouts.app')

@section('title', 'Penarikan Saldo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Penarikan Saldo</h4>
    <a href="{{ route('saldo.index') }}" class="btn btn-outline-success">Lihat Saldo</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Saldo saat ini</div>
                <div class="fs-3 fw-bold text-success">Rp {{ number_format($saldo, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Saldo yang bisa diajukan</div>
                <div class="fs-3 fw-bold">Rp {{ number_format($tersedia, 0, ',', '.') }}</div>
                <div class="small text-muted">Sudah dikurangi pengajuan yang masih menunggu.</div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold">Ajukan Penarikan</div>
    <div class="card-body">
        <form action="{{ route('penarikan.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="jumlah" class="form-label">Jumlah penarikan (Rp)</label>
                <input type="number" name="jumlah" id="jumlah"
                       class="form-control @error('jumlah') is-invalid @enderror"
                       value="{{ old('jumlah') }}" min="{{ $minimal }}" step="1" required>
                @error('jumlah')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Minimal Rp {{ number_format($minimal, 0, ',', '.') }}.</div>
            </div>
            <button type="submit" class="btn btn-success">Kirim Pengajuan</button>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Riwayat Penarikan</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Tanggal</th>
                    <th class="text-end">Jumlah</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayat as $r)
                    @php
                        $warna = [
                            'menunggu'  => 'warning text-dark',
                            'disetujui' => 'success',
                            'ditolak'   => 'danger',
                        ][$r->status] ?? 'secondary';
                    @endphp
                    <tr>
                        <td>{{ $r->id }}</td>
                        <td>{{ $r->tanggal->format('d-m-Y') }}</td>
                        <td class="text-end">Rp {{ number_format($r->jumlah, 0, ',', '.') }}</td>
                        <td><span class="badge bg-{{ $warna }}">{{ ucfirst($r->status) }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada pengajuan penarikan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $riwayat->links('pagination::bootstrap-5') }}
</div>
@endsection
