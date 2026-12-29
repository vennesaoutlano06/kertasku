@props(['title', 'subtitle' => null, 'eyebrow' => null])
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-5 sm:mb-6">
    <div>
        @if ($eyebrow)
            <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider">{{ $eyebrow }}</span>
        @endif
        <h1 class="text-xl sm:text-2xl font-bold text-slate-900 mt-1">{{ $title }}</h1>
        @if ($subtitle)
            <p class="text-xs sm:text-sm text-slate-600 mt-1">{{ $subtitle }}</p>
        @endif
    </div>
    <div class="flex items-center gap-2">{{ $slot }}</div>
</div>
