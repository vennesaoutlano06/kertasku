{{-- Formulir "Tambah Pesanan Setoran" (jendela pop-up). Dipanggil dari Dashboard. --}}
@php $hargaBahan = \App\Models\HargaBahan::orderBy('nama')->get(); @endphp

<x-modal id="modal-pesanan" title="Tambah Pesanan Setoran">
    <form method="POST" action="{{ route('pesanan.store') }}" class="space-y-3.5 sm:space-y-4">
        @csrf
        <input type="hidden" name="_modal" value="pesanan">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div>
                <label class="label">Tipe Customer</label>
                <select name="tipe_customer" class="input">
                    @foreach (config('layanan.tipe_customer') as $t)
                        <option value="{{ $t }}" @selected(old('tipe_customer') === $t)>{{ $t === 'Instansi' ? 'Instansi / Perusahaan' : $t }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Nama Customer / Instansi</label>
                <input type="text" name="nama_customer" required class="input" placeholder="Contoh: CV Karya Mandiri"
                       value="{{ old('nama_customer', auth()->user()->name) }}">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div>
                <label class="label">Metode Penyerahan</label>
                <select name="metode" id="pesanan-metode" onchange="ubahLabelAlamat()" class="input">
                    <option value="Pick Up" @selected(old('metode') === 'Pick Up')>Pick Up (Dijemput Armada)</option>
                    <option value="Pengantaran" @selected(old('metode') === 'Pengantaran')>Pengantaran (Antar ke Gudang)</option>
                </select>
            </div>
            <div>
                <label class="label">Area</label>
                <select name="area" class="input">
                    @foreach (config('layanan.area') as $a)
                        <option value="{{ $a }}" @selected(old('area') === $a)>{{ $a }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label id="pesanan-label-alamat" class="label">Detail Alamat Pick Up</label>
            <textarea name="alamat" rows="2" required class="input" placeholder="Nama jalan, nomor gedung/rumah, patokan...">{{ old('alamat') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div>
                <label class="label">Jenis Bahan</label>
                <select name="jenis_bahan" id="pesanan-bahan" onchange="hitungTaksiran()" class="input">
                    @foreach ($hargaBahan as $h)
                        <option value="{{ $h->nama }}" data-harga="{{ $h->harga_per_kg }}" @selected(old('jenis_bahan') === $h->nama)>{{ $h->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="label">Perkiraan Berat (Kg)</label>
                <input type="number" name="berat" id="pesanan-berat" min="1" step="0.1" value="{{ old('berat', 25) }}" required
                       oninput="hitungTaksiran()" class="input">
            </div>
        </div>

        <div class="p-3.5 sm:p-4 rounded-xl bg-emerald-50 border border-emerald-200 flex justify-between items-center">
            <span class="text-xs font-medium text-emerald-800">Taksiran Nilai Beli:</span>
            <span id="pesanan-taksiran" class="text-base sm:text-lg font-bold text-emerald-700">Rp 0</span>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-2">
            <button type="button" onclick="tutupModal('modal-pesanan')" class="btn-outline">Batal</button>
            <button type="submit" class="btn-primary">Simpan Pesanan</button>
        </div>
    </form>
</x-modal>

@push('scripts')
<script>
    function hitungTaksiran() {
        const opsi  = document.getElementById('pesanan-bahan');
        const harga = parseInt(opsi.options[opsi.selectedIndex]?.dataset.harga || 0);
        const berat = parseFloat(document.getElementById('pesanan-berat').value) || 0;
        document.getElementById('pesanan-taksiran').textContent = 'Rp ' + Math.round(harga * berat).toLocaleString('id-ID');
    }
    function ubahLabelAlamat() {
        const m = document.getElementById('pesanan-metode').value;
        document.getElementById('pesanan-label-alamat').textContent = m === 'Pick Up' ? 'Detail Alamat Pick Up' : 'Catatan Pengantaran ke Gudang';
    }
    document.addEventListener('DOMContentLoaded', () => {
        hitungTaksiran(); ubahLabelAlamat();
        @if ($errors->any() && old('_modal') === 'pesanan')
            bukaModal('modal-pesanan');
        @endif
    });
</script>
@endpush
