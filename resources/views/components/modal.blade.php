@props(['id', 'title', 'maxWidth' => 'max-w-lg'])
<div id="{{ $id }}" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden items-end sm:items-center justify-center p-0 sm:p-4"
     onclick="if (event.target === this) tutupModal('{{ $id }}')">
    <div class="bg-white rounded-t-2xl sm:rounded-2xl {{ $maxWidth }} w-full p-5 sm:p-6 shadow-2xl fade-in max-h-[92vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-4 sticky top-0 bg-white pb-2 border-b border-slate-100">
            <h2 class="text-base sm:text-lg font-bold text-slate-900">{{ $title }}</h2>
            <button type="button" onclick="tutupModal('{{ $id }}')" class="text-slate-400 hover:text-slate-700 text-2xl leading-none p-1">&times;</button>
        </div>
        {{ $slot }}
    </div>
</div>
