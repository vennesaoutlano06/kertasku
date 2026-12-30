<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') - KertasKu</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Kelas siap pakai (dipakai semua halaman) --}}
    <style type="text/tailwindcss">
        @layer components {
            .input   { @apply w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500; }
            .label   { @apply block text-xs font-semibold text-slate-700 mb-1; }
            .btn-primary { @apply inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition shadow-sm; }
            .btn-dark    { @apply inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition; }
            .btn-outline { @apply inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium transition; }
            .btn-danger  { @apply inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg bg-rose-600 hover:bg-rose-500 text-white text-sm font-semibold transition; }
            .btn-sm      { @apply !px-3 !py-1.5 !text-xs; }
            .th { @apply px-4 py-3 text-left; }
            .td { @apply px-4 py-3.5; }
        }
    </style>
    <style>
        body { font-family: 'Inter', sans-serif; -webkit-tap-highlight-color: transparent; }
        .fade-in { animation: fadeIn .25s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    @stack('head')
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    @include('layouts.partials.navbar')

    <main class="flex-1 max-w-7xl w-full mx-auto px-3.5 sm:px-6 lg:px-8 py-5 sm:py-8">

        {{-- Banner pengumuman (diatur admin di menu Kelola Website) --}}
        @php $banner = \App\Models\Pengaturan::ambil('banner'); @endphp
        @if ($banner)
            <div class="mb-5 p-3 sm:p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm flex items-start sm:items-center gap-2.5">
                <span class="px-2 py-0.5 rounded bg-emerald-600 text-white text-[10px] sm:text-[11px] font-bold uppercase shrink-0">Info</span>
                <span class="font-medium leading-snug">{{ $banner }}</span>
            </div>
        @endif

        {{-- Pesan sukses / error --}}
        @if (session('success'))
            <div class="mb-5 p-3 sm:p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm flex items-start sm:items-center gap-2.5">
                <span class="px-2 py-0.5 rounded bg-emerald-600 text-white text-[10px] sm:text-[11px] font-bold uppercase shrink-0">Info</span>
                <span class="font-medium leading-snug">{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="mb-5 p-3 sm:p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs sm:text-sm flex items-start sm:items-center gap-2.5">
                <span class="px-2 py-0.5 rounded bg-rose-600 text-white text-[10px] sm:text-[11px] font-bold uppercase shrink-0">Gagal</span>
                <span class="font-medium leading-snug">{{ session('error') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-5 p-3 sm:p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs sm:text-sm">
                <p class="font-semibold mb-1">Periksa kembali isian kamu:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="fade-in">
            @yield('content')
        </div>
    </main>

    <footer class="bg-white border-t border-slate-200 py-5 px-4 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} KertasKu. Tugas Besar Pengembangan Aplikasi Web, Telkom University Surabaya.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
    <script>
        // Form yang punya atribut data-konfirmasi="..." akan meminta konfirmasi lewat SweetAlert2
        // (kalau SweetAlert2 gagal dimuat, dipakai konfirmasi bawaan browser).
        document.addEventListener('submit', function (e) {
            const form = e.target;
            const teks = form.dataset ? form.dataset.konfirmasi : null;
            if (!teks) return;
            e.preventDefault();
            if (!window.Swal) { if (confirm(teks)) form.submit(); return; }
            Swal.fire({
                title: 'Yakin?', text: teks, icon: 'warning',
                showCancelButton: true, confirmButtonText: 'Ya, lanjutkan', cancelButtonText: 'Batal',
                confirmButtonColor: '#059669', cancelButtonColor: '#64748b'
            }).then(function (hasil) { if (hasil.isConfirmed) form.submit(); });
        });

        function bukaModal(id) { const m = document.getElementById(id); if (m) { m.classList.remove('hidden'); m.classList.add('flex'); } }
        function tutupModal(id) { const m = document.getElementById(id); if (m) { m.classList.add('hidden'); m.classList.remove('flex'); } }
    </script>
    @stack('scripts')
</body>
</html>
