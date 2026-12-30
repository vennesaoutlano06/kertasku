@extends('layouts.app')
@section('title', 'Kelola Pengguna')

@section('content')
<x-page-header eyebrow="Panel Admin" title="Kelola Pengguna"
               subtitle="Tambah, aktifkan atau nonaktifkan, dan hapus akun customer maupun admin." />

<x-card>
    <form method="POST" action="{{ route('pengguna.store') }}"
          class="grid grid-cols-1 sm:grid-cols-5 gap-3 mb-6 p-3.5 sm:p-4 rounded-xl bg-slate-50 border border-slate-200">
        @csrf
        <input type="text" name="name" required placeholder="Nama Lengkap" value="{{ old('name') }}" class="input">
        <input type="email" name="email" required placeholder="Email" value="{{ old('email') }}" class="input">
        <input type="password" name="password" required placeholder="Password (min. 6)" class="input">
        <select name="role" class="input">
            <option value="user">Customer</option>
            <option value="admin">Admin</option>
        </select>
        <button type="submit" class="btn-dark">+ Tambah Akun</button>
    </form>

    {{-- HP: kartu --}}
    <div class="md:hidden space-y-3">
        @foreach ($pengguna as $u)
            @php $aktif = (int) ($u->aktif ?? 1) === 1; @endphp
            <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <div class="font-bold text-slate-900 text-sm truncate">{{ $u->name }}</div>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-[11px] text-slate-500 truncate">{{ $u->email }}</span>
                        <x-badge :status="$u->role" />
                    </div>
                </div>
                <div class="flex flex-col items-end gap-1.5 shrink-0">
                    <form method="POST" action="{{ route('pengguna.toggle', $u) }}">@csrf @method('PATCH')
                        <button class="text-xs font-semibold {{ $aktif ? 'text-emerald-600' : 'text-slate-400' }}">{{ $aktif ? '● Aktif' : '○ Nonaktif' }}</button>
                    </form>
                    <form method="POST" action="{{ route('pengguna.destroy', $u) }}" data-konfirmasi="Akun ini akan dihapus permanen.">@csrf @method('DELETE')
                        <button class="text-xs text-rose-600 font-medium hover:underline">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Desktop: tabel --}}
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr><th class="th">Nama</th><th class="th">Email</th><th class="th">Peran</th><th class="th">Status</th><th class="th text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($pengguna as $u)
                    @php $aktif = (int) ($u->aktif ?? 1) === 1; @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="td font-medium text-slate-900">{{ $u->name }}</td>
                        <td class="td font-mono text-xs text-slate-600">{{ $u->email }}</td>
                        <td class="td"><x-badge :status="$u->role" /></td>
                        <td class="td">
                            <form method="POST" action="{{ route('pengguna.toggle', $u) }}">@csrf @method('PATCH')
                                <button class="text-xs font-semibold {{ $aktif ? 'text-emerald-600' : 'text-slate-400' }}">{{ $aktif ? '● Aktif' : '○ Nonaktif' }}</button>
                            </form>
                        </td>
                        <td class="td text-right">
                            <form method="POST" action="{{ route('pengguna.destroy', $u) }}" data-konfirmasi="Akun ini akan dihapus permanen.">@csrf @method('DELETE')
                                <button class="text-xs text-rose-600 hover:underline font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-card>
@endsection
