@extends('layouts.app')
@section('title', 'Profil Perusahaan')

@section('content')
<div class="space-y-5 sm:space-y-8">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-8">
        <div class="max-w-3xl">
            <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Tentang Kami</span>
            <h1 class="text-xl sm:text-3xl font-bold text-slate-900 mt-1 mb-3 sm:mb-4">Profil Perusahaan KertasKu</h1>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-4">
                <strong>KertasKu</strong> adalah layanan pengepul, pemilahan, dan daur ulang kertas bekas yang beroperasi di wilayah
                <strong>Sidoarjo dan Surabaya</strong>. Kami membantu instansi, percetakan, sekolah, dan rumah tangga
                menyetorkan kertas bekas dengan mudah, dijemput langsung atau diantar ke gudang, dengan taksiran nilai yang transparan.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 mt-5">
            <div class="p-4 sm:p-5 rounded-xl bg-emerald-50 border border-emerald-100">
                <h3 class="font-bold text-emerald-900 mb-1.5 text-sm sm:text-base">Visi</h3>
                <p class="text-xs sm:text-sm text-emerald-800 leading-relaxed">Menjadi mitra pengepul dan distribusi daur ulang kertas yang terpercaya, transparan, dan terdigitalisasi di Jawa Timur.</p>
            </div>
            <div class="p-4 sm:p-5 rounded-xl bg-slate-100 border border-slate-200">
                <h3 class="font-bold text-slate-900 mb-1.5 text-sm sm:text-base">Misi</h3>
                <ul class="text-xs sm:text-sm text-slate-700 space-y-1 list-disc list-inside leading-relaxed">
                    <li>Menyediakan layanan jemput bola dan pengantaran yang fleksibel.</li>
                    <li>Menjamin penimbangan yang akurat dan pesan personal untuk setiap perkembangan pesanan.</li>
                    <li>Mengedukasi pemilahan kertas bernilai jual tinggi.</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="bg-slate-900 text-white rounded-2xl p-5 sm:p-8 grid grid-cols-1 sm:grid-cols-3 gap-5 sm:gap-6">
        <div>
            <p class="text-[11px] text-emerald-400 uppercase font-semibold">Alamat Gudang</p>
            <p class="text-sm mt-1 leading-relaxed">{{ \App\Models\Pengaturan::ambil('alamat') }}</p>
        </div>
        <div>
            <p class="text-[11px] text-emerald-400 uppercase font-semibold">Jam Operasional</p>
            <p class="text-sm mt-1">{{ \App\Models\Pengaturan::ambil('jam') }}</p>
        </div>
        <div>
            <p class="text-[11px] text-emerald-400 uppercase font-semibold">Kontak</p>
            <p class="text-sm mt-1 leading-relaxed">{{ \App\Models\Pengaturan::ambil('kontak') }}</p>
        </div>
    </div>
</div>
@endsection
