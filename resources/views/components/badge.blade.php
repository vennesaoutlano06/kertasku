@props(['status'])
@php
    $s = strtolower((string) $status);
    $kelas = match ($s) {
        'menunggu'                       => 'bg-amber-100 text-amber-800',
        'dijemput'                       => 'bg-blue-100 text-blue-800',
        'ditimbang'                      => 'bg-purple-100 text-purple-800',
        'selesai', 'aktif', 'user', 'customer' => 'bg-emerald-100 text-emerald-800',
        'admin'                          => 'bg-amber-100 text-amber-800',
        'ditolak', 'nonaktif'            => 'bg-rose-100 text-rose-800',
        default                          => 'bg-slate-100 text-slate-700',
    };
@endphp
<span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold {{ $kelas }}">{{ ucfirst($status) }}</span>
