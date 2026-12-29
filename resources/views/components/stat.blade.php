@props(['label', 'value', 'hint' => null, 'tone' => 'slate'])
@php
    $warna = [
        'slate'   => 'text-slate-900',
        'emerald' => 'text-emerald-600',
        'amber'   => 'text-amber-600',
        'rose'    => 'text-rose-600',
    ][$tone] ?? 'text-slate-900';
@endphp
<div class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200 shadow-sm">
    <p class="text-[10px] sm:text-xs font-medium text-slate-500 uppercase tracking-wider">{{ $label }}</p>
    <p class="text-xl sm:text-2xl font-bold mt-1 truncate {{ $warna }}">{{ $value }}</p>
    @if ($hint)
        <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5">{{ $hint }}</p>
    @endif
</div>
