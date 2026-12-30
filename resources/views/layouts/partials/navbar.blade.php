@php
    $user    = auth()->user();
    $isAdmin = $user && $user->role === 'admin';

    // [label, nama route, pola menu aktif, siapa yang boleh lihat: semua | login | admin]
    // Route yang belum ada otomatis disembunyikan (tidak bikin error).
    $semuaMenu = [
        ['Dashboard',         'beranda',        'beranda*',    'login'],
        ['Profil Perusahaan', 'perusahaan',     'perusahaan*', 'semua'],
        ['Cakupan Area',      'area',           'area*',       'semua'],
        ['Kelola Pengguna',   'pengguna.index', 'pengguna*',   'admin'],
        ['Kelola Website',    'website.edit',   'website*',    'admin'],
        ['Rekap Pesanan',     'rekap.index',    'rekap*',      'admin'],
    ];

    $menu = array_filter($semuaMenu, function ($m) use ($user, $isAdmin) {
        if (! \Illuminate\Support\Facades\Route::has($m[1])) return false;
        return match ($m[3]) {
            'semua' => true,
            'login' => (bool) $user,
            'admin' => $isAdmin,
        };
    });

    $aktif   = 'bg-emerald-600 text-white';
    $biasa   = 'text-slate-300 hover:text-white hover:bg-slate-800';
    $biasaAd = 'text-amber-300 hover:text-white hover:bg-slate-800';
@endphp

<nav class="bg-slate-900 text-white sticky top-0 z-40 shadow-md">
    <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-14 sm:h-16">

            <a href="{{ url('/') }}" class="flex items-center space-x-2.5 sm:space-x-3">
                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-emerald-500 flex items-center justify-center font-bold text-slate-900 text-base sm:text-lg shadow shrink-0">KK</div>
                <div class="min-w-0">
                    <span class="font-bold text-base sm:text-lg tracking-tight block leading-tight">KertasKu</span>
                    <p class="text-[10px] sm:text-[11px] text-emerald-400 leading-none truncate">Eco Recycling &bull; Sidoarjo&ndash;Sby</p>
                </div>
            </a>

            <div class="hidden lg:flex items-center space-x-1">
                @foreach ($menu as $m)
                    <a href="{{ route($m[1]) }}" class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs($m[2]) ? $aktif : ($m[3] === 'admin' ? $biasaAd : $biasa) }}">{{ $m[0] }}</a>
                @endforeach
            </div>

            <div class="flex items-center space-x-2">
                {{-- Lonceng pesan personal (dibuat George) --}}
                @includeIf('layouts.partials.notifikasi')

                @auth
                    <span class="hidden sm:inline-block text-xs px-2.5 py-1 rounded-full bg-slate-800 border border-slate-700 text-emerald-300 font-medium">
                        {{ $user->name }} &bull; {{ $isAdmin ? 'Admin' : 'Customer' }}
                    </span>
                    @if (\Illuminate\Support\Facades\Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 sm:py-2 rounded-lg bg-rose-600 hover:bg-rose-500 text-white font-medium text-xs sm:text-sm transition">Keluar</button>
                        </form>
                    @endif
                @else
                    @if (\Illuminate\Support\Facades\Route::has('register'))
                        <a href="{{ route('register') }}" class="hidden sm:inline-block px-3.5 py-2 rounded-lg text-sm text-slate-300 hover:text-white hover:bg-slate-800 transition">Daftar</a>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('login'))
                        <a href="{{ route('login') }}" class="px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-lg bg-emerald-500 hover:bg-emerald-400 text-slate-900 font-semibold text-xs sm:text-sm transition shadow">Masuk</a>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    @if (count($menu) > 0)
        <div class="lg:hidden flex overflow-x-auto no-scrollbar border-t border-slate-800 text-xs bg-slate-900/95">
            @foreach ($menu as $m)
                <a href="{{ route($m[1]) }}" class="flex-1 min-w-[82px] whitespace-nowrap px-3 py-3 text-center border-b-2 transition {{ request()->routeIs($m[2]) ? 'font-semibold text-emerald-400 border-emerald-400' : 'font-medium border-transparent ' . ($m[3] === 'admin' ? 'text-amber-300' : 'text-slate-400') }}">{{ $m[0] }}</a>
            @endforeach
        </div>
    @endif
</nav>
