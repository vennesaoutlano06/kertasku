@props(['badge' => null, 'title', 'subtitle' => null])
<div class="bg-gradient-to-r from-slate-900 via-slate-800 to-emerald-900 rounded-2xl p-5 sm:p-8 text-white shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-5">
    <div>
        @if ($badge)
            <span class="inline-block px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-[11px] sm:text-xs font-semibold mb-2.5">{{ $badge }}</span>
        @endif
        <h1 class="text-xl sm:text-3xl font-bold mb-2 leading-tight">{{ $title }}</h1>
        @if ($subtitle)
            <p class="text-slate-300 text-xs sm:text-sm max-w-xl leading-relaxed">{{ $subtitle }}</p>
        @endif
    </div>
    <div class="flex flex-col sm:flex-row gap-2.5 sm:gap-3 w-full md:w-auto">{{ $slot }}</div>
</div>
