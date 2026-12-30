@extends('layouts.app')
@section('title', 'Kelola Website')

@section('content')
<x-page-header eyebrow="Panel Admin" title="Kelola Website"
               subtitle="Ubah harga beli per kg, pengumuman, dan informasi usaha. Perubahan langsung tampil di website." />

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-6">
    <x-card title="Kelola Harga Beli per Kg">
        <form method="POST" action="{{ route('website.harga') }}" class="space-y-3">
            @csrf @method('PUT')
            @foreach ($harga as $h)
                <div class="flex items-center justify-between gap-3">
                    <label class="text-xs sm:text-sm font-medium text-slate-700">{{ $h->nama }}</label>
                    <input type="number" name="harga[{{ $h->id }}]" value="{{ old('harga.' . $h->id, $h->harga_per_kg) }}" min="100"
                           class="input !w-32 sm:!w-36 text-right">
                </div>
            @endforeach
            <button type="submit" class="btn-dark w-full mt-4 py-3">Simpan Daftar Harga</button>
        </form>
    </x-card>

    <x-card title="Kelola Info &amp; Pengumuman Website">
        <form method="POST" action="{{ route('website.info') }}" class="space-y-3.5">
            @csrf @method('PUT')
            <div>
                <label class="label">Banner Pengumuman (kosongkan untuk menyembunyikan)</label>
                <input type="text" name="banner" value="{{ old('banner', $info['banner']) }}" class="input">
            </div>
            <div>
                <label class="label">Alamat Gudang</label>
                <input type="text" name="alamat" value="{{ old('alamat', $info['alamat']) }}" required class="input">
            </div>
            <div>
                <label class="label">Jam Operasional</label>
                <input type="text" name="jam" value="{{ old('jam', $info['jam']) }}" required class="input">
            </div>
            <div>
                <label class="label">Kontak</label>
                <input type="text" name="kontak" value="{{ old('kontak', $info['kontak']) }}" required class="input">
            </div>
            <button type="submit" class="btn-primary w-full py-3">Simpan Informasi</button>
        </form>
    </x-card>
</div>
@endsection
