@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php
    $adaModal  = \Illuminate\Support\Facades\View::exists('pesanan._modal');
    $adaAuto   = \Illuminate\Support\Facades\Route::has('pesanan.auto-update');
@endphp
<div class="space-y-5 sm:space-y-8">

    <x-hero badge="Platform Setoran &amp; Penjemputan Kertas" title="Selamat Datang di KertasKu"
            subtitle="Solusi cepat jual dan setor kertas bekas untuk perkantoran, percetakan, sekolah, dan rumah tangga di wilayah Sidoarjo dan Surabaya.">
        @if ($adaModal)
            <button type="button" onclick="bukaModal('modal-pesanan')"
                    class="w-full sm:w-auto px-5 py-3 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-900 font-bold text-sm transition shadow-lg text-center">
                + Tambah Pesanan Setoran
            </button>
        @endif
        @if ($admin && $adaAuto)
            <form method="POST" action="{{ route('pesanan.auto-update') }}" class="w-full sm:w-auto"
                  data-konfirmasi="Semua pesanan yang belum selesai akan dimajukan satu tahap dan pemiliknya dikirimi pesan personal.">
                @csrf
                <button class="w-full px-4 py-3 rounded-xl bg-slate-700 hover:bg-slate-600 text-white font-semibold text-xs sm:text-sm transition border border-slate-500">
                    ⚡ Simulasikan Auto-Update
                </button>
            </form>
        @endif
    </x-hero>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <x-stat label="Total Pesanan" :value="$statistik['total']" hint="Transaksi tercatat" />
        <x-stat label="Total Berat (Kg)" :value="rtrim(rtrim(number_format($statistik['berat'], 2, ',', '.'), '0'), ',') . ' kg'" hint="Akumulasi setoran" />
        <x-stat label="Estimasi Nilai" :value="$statistik['nilai']" hint="Harga/kg aktif" tone="emerald" />
        <x-stat label="Menunggu" :value="$statistik['menunggu']" hint="Perlu dijemput" tone="amber" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 sm:gap-6">
        <x-card title="Distribusi Berat Berdasarkan Jenis Bahan (Kg)" class="lg:col-span-2">
            <div class="h-56 sm:h-64"><canvas id="grafikBahan"></canvas></div>
        </x-card>
        <x-card title="Daftar Harga Beli per Kg">
            <div class="space-y-2.5">
                @foreach ($harga as $h)
                    <div class="flex justify-between items-center text-sm p-2.5 rounded-lg bg-slate-50 border border-slate-100">
                        <span class="text-slate-700">{{ $h->nama }}</span>
                        <span class="font-bold text-emerald-700">{{ \App\Services\PesananService::rupiah($h->harga_per_kg) }}</span>
                    </div>
                @endforeach
            </div>
        </x-card>
    </div>

    @includeIf('pesanan._tabel')
</div>

@includeIf('pesanan._modal')
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7"></script>
<script>
    new Chart(document.getElementById('grafikBahan'), {
        type: 'bar',
        data: {
            labels: @json($grafik['label']),
            datasets: [{
                label: 'Total Berat (kg)',
                data: @json($grafik['data']),
                backgroundColor: ['#059669', '#10b981', '#34d399', '#0f766e', '#64748b'],
                borderRadius: 6
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { color: '#f1f5f9' } }, x: { grid: { display: false }, ticks: { font: { size: 10 } } } }
        }
    });
</script>
@endpush
