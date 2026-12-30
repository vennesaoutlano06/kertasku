@extends('layouts.app')
@section('title', 'Rekap Pesanan')

@push('head')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
@endpush

@section('content')
<x-page-header eyebrow="Panel Admin" title="Rekap Pesanan"
               subtitle="Cari, urutkan, dan unduh rekap pesanan setoran dalam bentuk Excel atau PDF.">
    <a href="{{ route('rekap.excel', request()->query()) }}" class="btn-primary">Unduh Excel</a>
    <a href="{{ route('rekap.pdf', request()->query()) }}" class="btn-dark">Unduh PDF</a>
</x-page-header>

<div class="space-y-5">
    <x-card title="Filter">
        <form method="GET" action="{{ route('rekap.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            <div>
                <label class="label">Status</label>
                <select name="status" class="input">
                    <option value="">Semua status</option>
                    @foreach (config('layanan.status') as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div><label class="label">Dari tanggal</label><input type="date" name="dari" value="{{ request('dari') }}" class="input"></div>
            <div><label class="label">Sampai tanggal</label><input type="date" name="sampai" value="{{ request('sampai') }}" class="input"></div>
            <div class="flex gap-2">
                <button class="btn-primary flex-1">Terapkan</button>
                <a href="{{ route('rekap.index') }}" class="btn-outline">Reset</a>
            </div>
        </form>
    </x-card>

    <div class="grid grid-cols-3 gap-3 sm:gap-4">
        <x-stat label="Jumlah Pesanan" :value="$ringkas['jumlah']" />
        <x-stat label="Total Berat" :value="rtrim(rtrim(number_format($ringkas['berat'], 2, ',', '.'), '0'), ',') . ' kg'" />
        <x-stat label="Total Taksiran" :value="$ringkas['nilai']" tone="emerald" />
    </div>

    <x-card title="Data Pesanan">
        <div class="overflow-x-auto">
            <table id="tabel-rekap" class="display w-full text-sm">
                <thead>
                    <tr><th>Kode</th><th>Tanggal</th><th>Customer</th><th>Bahan</th><th>Berat (kg)</th><th>Taksiran</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @foreach ($pesanan as $p)
                        <tr>
                            <td>{{ $p->kode }}</td>
                            <td data-order="{{ $p->created_at->format('Y-m-d H:i') }}">{{ $p->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $p->nama_customer }}</td>
                            <td>{{ $p->jenis_bahan }}</td>
                            <td data-order="{{ $p->berat }}">{{ $p->berat_teks }}</td>
                            <td data-order="{{ $p->estimasi_nilai }}">{{ $p->estimasi_rupiah }}</td>
                            <td>{{ ucfirst($p->status) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script>
    new DataTable('#tabel-rekap', {
        pageLength: 10,
        order: [[1, 'desc']],
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            zeroRecords: 'Tidak ada data yang cocok',
            emptyTable: 'Belum ada pesanan',
            paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
        }
    });
</script>
@endpush
