@props(['title' => null, 'subtitle' => null, 'padding' => true])
<div {{ $attributes->merge(['class' => 'bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden']) }}>
    @if ($title)
        <div class="p-4 sm:p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-sm sm:text-base font-bold text-slate-900">{{ $title }}</h2>
                @if ($subtitle)
                    <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
            @if (isset($actions))
                <div class="flex items-center gap-2">{{ $actions }}</div>
            @endif
        </div>
    @endif
    <div class="{{ $padding ? 'p-4 sm:p-6' : '' }}">{{ $slot }}</div>
</div>
