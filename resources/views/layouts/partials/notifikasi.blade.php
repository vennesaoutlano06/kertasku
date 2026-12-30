{{-- Lonceng + jendela "Pesan Personal Sistem". Dipanggil dari navbar. --}}
@auth
@php
    $u      = auth()->user();
    $admin  = $u->role === 'admin';
    $daftar = \App\Models\Pesan::with(['pesanan', 'user'])
        ->when(! $admin, fn ($q) => $q->where('user_id', $u->id))
        ->latest()->limit(30)->get();
    $belum  = $admin ? 0 : $daftar->where('dibaca', false)->count();
@endphp

<button type="button" onclick="bukaNotif()" title="Pesan Personal"
        class="relative p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-emerald-300 transition">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
    </svg>
    @if ($belum > 0)
        <span id="notif-count" class="absolute -top-1 -right-1 bg-rose-500 text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center">{{ $belum > 9 ? '9+' : $belum }}</span>
    @endif
</button>

<x-modal id="modal-notif" title="Pesan Personal Sistem">
    <div class="space-y-3">
        @forelse ($daftar as $m)
            <div class="p-3.5 rounded-xl border text-xs {{ ! $admin && ! $m->dibaca ? 'bg-emerald-50 border-emerald-200' : 'bg-slate-50 border-slate-200' }}">
                <div class="flex justify-between items-center mb-1">
                    <span class="font-bold text-emerald-700">{{ $m->pesanan?->kode ?? 'Info' }}@if ($admin) <span class="text-slate-400 font-normal">&rarr; {{ $m->user?->name }}</span>@endif</span>
                    <span class="text-slate-400">{{ $m->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <p class="text-slate-700 leading-relaxed">{{ $m->isi }}</p>
            </div>
        @empty
            <p class="text-sm text-slate-400 text-center py-6">Belum ada pesan personal.</p>
        @endforelse
    </div>
</x-modal>

<script>
    function bukaNotif() {
        bukaModal('modal-notif');
        @if (\Illuminate\Support\Facades\Route::has('notifikasi.baca'))
        fetch('{{ route('notifikasi.baca') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' }
        }).then(() => { const b = document.getElementById('notif-count'); if (b) b.remove(); });
        @endif
    }
</script>
@endauth
