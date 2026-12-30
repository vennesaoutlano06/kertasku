{{-- Dipakai di Dashboard. Butuh variabel $pesanan (kumpulan pesanan). --}}
@php $admin = auth()->check() && auth()->user()->role === 'admin'; @endphp

<x-card title="Daftar Pesanan Setoran"
        :subtitle="$admin ? 'Sebagai admin kamu bisa mengubah status dan menghapus pesanan.' : 'Pesanan milik kamu.'"
        :padding="false">
    <x-slot:actions>
        <select id="filter-status" onchange="filterPesanan()" class="input !w-auto !py-2 !text-xs">
            <option value="">Semua Status</option>
            @foreach (config('layanan.status') as $s)
                <option value="{{ $s }}">{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button type="button" onclick="bukaModal('modal-pesanan')" class="btn-primary btn-sm whitespace-nowrap">+ Baru</button>
    </x-slot:actions>

    {{-- Tampilan HP: kartu --}}
    <div class="md:hidden p-3 space-y-3 bg-slate-50/50">
        @forelse ($pesanan as $p)
            <div class="item-pesanan bg-white rounded-xl border border-slate-200 p-4 shadow-sm space-y-2.5" data-status="{{ $p->status }}">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <div class="font-mono text-[11px] font-semibold text-slate-500">{{ $p->kode }} &bull; {{ $p->tipe_customer }}</div>
                        <div class="font-bold text-slate-900 text-sm">{{ $p->nama_customer }}</div>
                    </div>
                    @if ($admin)
                        <form method="POST" action="{{ route('pesanan.status', $p) }}">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()" class="text-xs font-semibold rounded-lg px-2.5 py-1.5 border border-slate-300 bg-white">
                                @foreach (config('layanan.status') as $s)
                                    <option value="{{ $s }}" @selected($p->status === $s)>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </form>
                    @else
                        <x-badge :status="$p->status" />
                    @endif
                </div>
                <div class="grid grid-cols-2 gap-2 text-xs bg-slate-50 rounded-lg p-2.5 border border-slate-100">
                    <div><span class="text-slate-400 block text-[10px]">Bahan &amp; Berat</span><span class="font-semibold text-slate-800">{{ $p->jenis_bahan }} ({{ $p->berat_teks }} kg)</span></div>
                    <div class="text-right"><span class="text-slate-400 block text-[10px]">Taksiran Nilai</span><span class="font-bold text-emerald-700">{{ $p->estimasi_rupiah }}</span></div>
                </div>
                <div class="flex items-center justify-between text-xs text-slate-600 pt-1">
                    <div class="truncate pr-2"><span class="font-semibold text-slate-700">{{ $p->metode }}:</span> {{ $p->alamat }}</div>
                    @if ($admin)
                        <form method="POST" action="{{ route('pesanan.destroy', $p) }}" data-konfirmasi="Pesanan {{ $p->kode }} akan dihapus permanen.">
                            @csrf @method('DELETE')
                            <button class="text-xs text-rose-600 font-semibold shrink-0 px-2 py-1 rounded hover:bg-rose-50">Hapus</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-8 text-slate-400 text-sm bg-white rounded-xl border border-slate-200">Belum ada pesanan.</div>
        @endforelse
    </div>

    {{-- Tampilan desktop: tabel --}}
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="th">ID</th><th class="th">Customer / Tipe</th><th class="th">Metode &amp; Lokasi</th>
                    <th class="th">Jenis Bahan</th><th class="th">Berat</th><th class="th">Taksiran Nilai</th>
                    <th class="th">Status</th>@if ($admin)<th class="th text-right">Aksi</th>@endif
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($pesanan as $p)
                    <tr class="item-pesanan hover:bg-slate-50 transition" data-status="{{ $p->status }}">
                        <td class="td font-mono text-xs font-semibold text-slate-600">{{ $p->kode }}</td>
                        <td class="td">
                            <div class="font-medium text-slate-900">{{ $p->nama_customer }}</div>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-600">{{ $p->tipe_customer }}</span>
                        </td>
                        <td class="td text-xs">
                            <div class="font-semibold text-slate-700">{{ $p->metode }}</div>
                            <div class="text-slate-500 truncate max-w-[160px]" title="{{ $p->alamat }}">{{ $p->alamat }}</div>
                        </td>
                        <td class="td text-slate-700 text-xs font-medium">{{ $p->jenis_bahan }}</td>
                        <td class="td font-semibold text-slate-800">{{ $p->berat_teks }} kg</td>
                        <td class="td font-semibold text-emerald-700">{{ $p->estimasi_rupiah }}</td>
                        <td class="td">
                            @if ($admin)
                                <form method="POST" action="{{ route('pesanan.status', $p) }}">
                                    @csrf @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="text-xs font-semibold rounded-full px-2.5 py-1 border border-slate-300 bg-white">
                                        @foreach (config('layanan.status') as $s)
                                            <option value="{{ $s }}" @selected($p->status === $s)>{{ ucfirst($s) }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            @else
                                <x-badge :status="$p->status" />
                            @endif
                        </td>
                        @if ($admin)
                            <td class="td text-right">
                                <form method="POST" action="{{ route('pesanan.destroy', $p) }}" data-konfirmasi="Pesanan {{ $p->kode }} akan dihapus permanen.">
                                    @csrf @method('DELETE')
                                    <button class="text-xs text-rose-600 hover:underline font-medium">Hapus</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-8 text-slate-400 text-sm">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-card>

@push('scripts')
<script>
    function filterPesanan() {
        const pilih = document.getElementById('filter-status').value;
        document.querySelectorAll('.item-pesanan').forEach(el => {
            el.classList.toggle('hidden', pilih !== '' && el.dataset.status !== pilih);
        });
    }
</script>
@endpush
