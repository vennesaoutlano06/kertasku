@extends('layouts.app')
@section('title', 'Cakupan Area')

@section('content')
@php
    $wilayah = [
        'Kabupaten Sidoarjo' => ['Sedati', 'Waru', 'Gedangan', 'Buduran', 'Sidoarjo Kota'],
        'Kota Surabaya'      => ['Rungkut', 'Wonokromo', 'Gayungan', 'Jambangan', 'Gubeng'],
    ];
@endphp
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-8">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-8 space-y-4 sm:space-y-5">
        <div>
            <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Jangkauan Layanan</span>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 mt-1">Cakupan Area Penjemputan</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-1.5">Armada kami siap menjemput setoran kertas (minimal 20 kg untuk gratis jemput) di wilayah berikut:</p>
        </div>
        <div class="space-y-3.5">
            @foreach ($wilayah as $nama => $daftar)
                <div class="p-4 rounded-xl border {{ $loop->first ? 'border-emerald-200 bg-emerald-50/50' : 'border-slate-200 bg-slate-50' }}">
                    <h3 class="font-bold text-slate-900 text-sm mb-2">{{ $nama }}</h3>
                    <div class="flex flex-wrap gap-2 text-xs">
                        @foreach ($daftar as $d)
                            <span class="px-2.5 py-1 bg-white border border-slate-200 rounded-full">{{ $d }}</span>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-8">
        <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Kemitraan B2B</span>
        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mt-1 mb-2">Ajukan Kerja Sama</h2>
        <form method="POST" action="{{ route('kerjasama.store') }}" class="space-y-3.5 mt-4">
            @csrf
            <input type="text" name="instansi" required placeholder="Nama Instansi / Usaha" value="{{ old('instansi') }}" class="input">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <input type="text" name="pic" required placeholder="Nama PIC" value="{{ old('pic') }}" class="input">
                <input type="tel" name="whatsapp" required placeholder="No. WhatsApp" value="{{ old('whatsapp') }}" class="input">
            </div>
            <select name="volume" class="input">
                @foreach (config('layanan.volume_kerja_sama') as $v)
                    <option value="{{ $v }}">{{ $v }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-primary w-full py-3">Kirim Pengajuan Kerja Sama</button>
        </form>

        @if ($admin)
            <div class="mt-5 pt-4 border-t border-slate-200">
                <h3 class="text-xs font-bold text-slate-500 uppercase mb-2">Pengajuan Tersimpan (khusus admin)</h3>
                <div class="space-y-2 text-xs">
                    @forelse ($pengajuan as $p)
                        <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1">
                            <div><span class="font-bold text-slate-800">{{ $p->instansi }}</span><span class="text-slate-500"> &bull; {{ $p->pic }} ({{ $p->volume }}) &bull; {{ $p->whatsapp }}</span></div>
                            <span class="text-slate-400 text-[11px]">{{ $p->created_at->format('d/m/Y') }}</span>
                        </div>
                    @empty
                        <p class="text-slate-400">Belum ada pengajuan.</p>
                    @endforelse
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
