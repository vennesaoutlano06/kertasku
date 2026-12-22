@extends('layouts.kertasku')

@section('title', 'Periksa Setoran #' . $setoran->id)

@section('content')
<a href="{{ route('admin.setoran.index') }}" class="text-decoration-none">&larr; Kembali ke daftar</a>

@php
    $warna = [
        'menunggu'      => 'warning text-dark',
        'terverifikasi' => 'success',
        'ditolak'       => 'danger',
    ][$setoran->status] ?? 'secondary';
    $menunggu = $setoran->status === 'menunggu';
@endphp

<div class="row g-3 mt-1">
    {{-- Kolom kiri: info dan foto --}}
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Setoran #{{ $setoran->id }}</div>
            <div class="card-body">
                <div class="mb-2"><span class="text-muted">Penyetor</span><br>{{ $setoran->user->name }}</div>
                <div class="mb-2"><span class="text-muted">Tanggal</span><br>{{ $setoran->tanggal->format('d-m-Y') }}</div>
                <div class="mb-3">
                    <span class="text-muted">Status</span><br>
                    <span class="badge bg-{{ $warna }}">{{ ucfirst($setoran->status) }}</span>
                </div>
                @if ($setoran->catatan_admin)
                    <div class="mb-3"><span class="text-muted">Catatan admin</span><br>{{ $setoran->catatan_admin }}</div>
                @endif
                @if ($setoran->foto)
                    <a href="{{ asset('storage/' . $setoran->foto) }}" target="_blank">
                        <img src="{{ asset('storage/' . $setoran->foto) }}" class="img-fluid rounded" alt="Foto kertas">
                    </a>
                @else
                    <p class="text-muted mb-0">Tidak ada foto.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Kolom kanan: rincian dan aksi --}}
    <div class="col-lg-8">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Rincian kertas</div>
            <div class="card-body">
                @if ($menunggu)
                    <form action="{{ route('admin.setoran.verifikasi', $setoran) }}" method="POST">
                        @csrf
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Jenis</th>
                                        <th>Harga/kg</th>
                                        <th>Estimasi (kg)</th>
                                        <th style="width: 150px">Berat aktual (kg)</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($setoran->detail as $d)
                                        @php $harga = $jenis[$d->jenis_kertas_id]->harga_per_kg ?? 0; @endphp
                                        <tr>
                                            <td>{{ $jenis[$d->jenis_kertas_id]->nama ?? '-' }}</td>
                                            <td>Rp {{ number_format($harga, 0, ',', '.') }}</td>
                                            <td>{{ $d->berat_estimasi }}</td>
                                            <td>
                                                <input type="number" step="0.01" min="0" required
                                                       name="berat_aktual[{{ $d->id }}]"
                                                       value="{{ old('berat_aktual.' . $d->id, $d->berat_estimasi) }}"
                                                       class="form-control berat-input"
                                                       data-harga="{{ $harga }}">
                                            </td>
                                            <td class="text-end subtotal">-</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4" class="text-end">Total nilai</th>
                                        <th class="text-end" id="total">-</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="mb-3">
                            <label for="catatan_admin" class="form-label">Catatan (opsional)</label>
                            <textarea id="catatan_admin" name="catatan_admin" rows="2"
                                      class="form-control">{{ old('catatan_admin') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-success">Verifikasi setoran</button>
                    </form>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Jenis</th>
                                    <th>Harga/kg</th>
                                    <th>Estimasi (kg)</th>
                                    <th>Berat aktual (kg)</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($setoran->detail as $d)
                                    <tr>
                                        <td>{{ $jenis[$d->jenis_kertas_id]->nama ?? '-' }}</td>
                                        <td>Rp {{ number_format($jenis[$d->jenis_kertas_id]->harga_per_kg ?? 0, 0, ',', '.') }}</td>
                                        <td>{{ $d->berat_estimasi }}</td>
                                        <td>{{ $d->berat_aktual ?? '-' }}</td>
                                        <td class="text-end">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-end">Total nilai</th>
                                    <th class="text-end">Rp {{ number_format($setoran->total_nilai, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        @if ($menunggu)
            <div class="card shadow-sm border-danger">
                <div class="card-header bg-white fw-semibold text-danger">Tolak setoran</div>
                <div class="card-body">
                    <form action="{{ route('admin.setoran.tolak', $setoran) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="alasan" class="form-label">Alasan penolakan (wajib)</label>
                            <textarea id="alasan" name="catatan_admin" rows="2" class="form-control" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-outline-danger"
                                onclick="return confirm('Yakin menolak setoran ini?')">Tolak setoran</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    const rupiah = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');

    function hitung() {
        let total = 0;
        document.querySelectorAll('.berat-input').forEach(inp => {
            const sub = (parseFloat(inp.value) || 0) * parseFloat(inp.dataset.harga);
            inp.closest('tr').querySelector('.subtotal').textContent = rupiah(sub);
            total += sub;
        });
        const el = document.getElementById('total');
        if (el) el.textContent = rupiah(total);
    }

    if (document.querySelector('.berat-input')) {
        document.querySelectorAll('.berat-input').forEach(i => i.addEventListener('input', hitung));
        hitung();
    }
</script>
@endpush@extends('layouts.kertasku')

@section('title', 'Periksa Setoran #' . $setoran->id)

@section('content')
<a href="{{ route('admin.setoran.index') }}" class="text-decoration-none">&larr; Kembali ke daftar</a>

@php
    $warna = [
        'menunggu'      => 'warning text-dark',
        'terverifikasi' => 'success',
        'ditolak'       => 'danger',
    ][$setoran->status] ?? 'secondary';
    $menunggu = $setoran->status === 'menunggu';
@endphp

<div class="row g-3 mt-1">
    {{-- Kolom kiri: info dan foto --}}
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Setoran #{{ $setoran->id }}</div>
            <div class="card-body">
                <div class="mb-2"><span class="text-muted">Penyetor</span><br>{{ $setoran->user->name }}</div>
                <div class="mb-2"><span class="text-muted">Tanggal</span><br>{{ $setoran->tanggal->format('d-m-Y') }}</div>
                <div class="mb-3">
                    <span class="text-muted">Status</span><br>
                    <span class="badge bg-{{ $warna }}">{{ ucfirst($setoran->status) }}</span>
                </div>
                @if ($setoran->catatan_admin)
                    <div class="mb-3"><span class="text-muted">Catatan admin</span><br>{{ $setoran->catatan_admin }}</div>
                @endif
                @if ($setoran->foto)
                    <a href="{{ asset('storage/' . $setoran->foto) }}" target="_blank">
                        <img src="{{ asset('storage/' . $setoran->foto) }}" class="img-fluid rounded" alt="Foto kertas">
                    </a>
                @else
                    <p class="text-muted mb-0">Tidak ada foto.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Kolom kanan: rincian dan aksi --}}
    <div class="col-lg-8">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Rincian kertas</div>
            <div class="card-body">
                @if ($menunggu)
                    <form action="{{ route('admin.setoran.verifikasi', $setoran) }}" method="POST">
                        @csrf
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Jenis</th>
                                        <th>Harga/kg</th>
                                        <th>Estimasi (kg)</th>
                                        <th style="width: 150px">Berat aktual (kg)</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($setoran->detail as $d)
                                        @php $harga = $jenis[$d->jenis_kertas_id]->harga_per_kg ?? 0; @endphp
                                        <tr>
                                            <td>{{ $jenis[$d->jenis_kertas_id]->nama ?? '-' }}</td>
                                            <td>Rp {{ number_format($harga, 0, ',', '.') }}</td>
                                            <td>{{ $d->berat_estimasi }}</td>
                                            <td>
                                                <input type="number" step="0.01" min="0" required
                                                       name="berat_aktual[{{ $d->id }}]"
                                                       value="{{ old('berat_aktual.' . $d->id, $d->berat_estimasi) }}"
                                                       class="form-control berat-input"
                                                       data-harga="{{ $harga }}">
                                            </td>
                                            <td class="text-end subtotal">-</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4" class="text-end">Total nilai</th>
                                        <th class="text-end" id="total">-</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="mb-3">
                            <label for="catatan_admin" class="form-label">Catatan (opsional)</label>
                            <textarea id="catatan_admin" name="catatan_admin" rows="2"
                                      class="form-control">{{ old('catatan_admin') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-success">Verifikasi setoran</button>
                    </form>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Jenis</th>
                                    <th>Harga/kg</th>
                                    <th>Estimasi (kg)</th>
                                    <th>Berat aktual (kg)</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($setoran->detail as $d)
                                    <tr>
                                        <td>{{ $jenis[$d->jenis_kertas_id]->nama ?? '-' }}</td>
                                        <td>Rp {{ number_format($jenis[$d->jenis_kertas_id]->harga_per_kg ?? 0, 0, ',', '.') }}</td>
                                        <td>{{ $d->berat_estimasi }}</td>
                                        <td>{{ $d->berat_aktual ?? '-' }}</td>
                                        <td class="text-end">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-end">Total nilai</th>
                                    <th class="text-end">Rp {{ number_format($setoran->total_nilai, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        @if ($menunggu)
            <div class="card shadow-sm border-danger">
                <div class="card-header bg-white fw-semibold text-danger">Tolak setoran</div>
                <div class="card-body">
                    <form action="{{ route('admin.setoran.tolak', $setoran) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="alasan" class="form-label">Alasan penolakan (wajib)</label>
                            <textarea id="alasan" name="catatan_admin" rows="2" class="form-control" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-outline-danger"
                                onclick="return confirm('Yakin menolak setoran ini?')">Tolak setoran</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    const rupiah = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');

    function hitung() {
        let total = 0;
        document.querySelectorAll('.berat-input').forEach(inp => {
            const sub = (parseFloat(inp.value) || 0) * parseFloat(inp.dataset.harga);
            inp.closest('tr').querySelector('.subtotal').textContent = rupiah(sub);
            total += sub;
        });
        const el = document.getElementById('total');
        if (el) el.textContent = rupiah(total);
    }

    if (document.querySelector('.berat-input')) {
        document.querySelectorAll('.berat-input').forEach(i => i.addEventListener('input', hitung));
        hitung();
    }
</script>
@endpush
