@extends('layouts.app')

@section('title', 'Laporan Setoran - KertasKu')

@section('content')
<h2 class="text-success fw-bold">Laporan Setoran</h2>

<form method="GET" class="row g-2 align-items-end mb-3">
    <div class="col-sm-4">
        <label for="dari">Dari tanggal</label>
        <input type="date" id="dari" name="dari" value="{{ $dari }}" class="form-control">
    </div>
    <div class="col-sm-4">
        <label for="sampai">Sampai tanggal</label>
        <input type="date" id="sampai" name="sampai" value="{{ $sampai }}" class="form-control">
    </div>
    <div class="col-sm-4">
        <button class="btn btn-success">Tampilkan</button>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-success">Kembali</a>
    </div>
</form>

<div class="mb-3">
    <a href="{{ route('admin.laporan.pdf', compact('dari', 'sampai')) }}" class="btn btn-success">Download PDF</a>
    <a href="{{ route('admin.laporan.excel', compact('dari', 'sampai')) }}" class="btn btn-outline-success">Download Excel</a>
</div>

<div class="card border-success">
    <div class="card-body table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nasabah</th>
                    <th>Berat (kg)</th>
                    <th>Nilai</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($setoran as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                        <td>{{ $item->user->name ?? '-' }}</td>
                        <td>{{ number_format($item->detail_sum_berat_aktual ?? 0, 2, ',', '.') }}</td>
                        <td>Rp{{ number_format($item->total_nilai ?? 0, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada setoran pada rentang tanggal ini.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3">Total</th>
                    <th>{{ number_format($totalBerat, 2, ',', '.') }}</th>
                    <th>Rp{{ number_format($totalNilai, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
