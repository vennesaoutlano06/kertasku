@extends('layouts.kertasku')

@section('title', 'Ajukan Setoran')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Ajukan Setoran Kertas</div>
            <div class="card-body">
                <form action="{{ route('setoran.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" id="tanggal" name="tanggal"
                               class="form-control @error('tanggal') is-invalid @enderror"
                               value="{{ old('tanggal', now()->toDateString()) }}">
                        @error('tanggal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <label class="form-label">Estimasi berat per jenis kertas (kg)</label>
                    <p class="text-muted small mb-2">Isi hanya jenis yang kamu setorkan. Berat akhir ditimbang oleh admin.</p>
                    @error('berat')
                        <div class="text-danger small mb-2">{{ $message }}</div>
                    @enderror

                    <div class="table-responsive mb-3">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Jenis kertas</th>
                                    <th>Harga per kg</th>
                                    <th style="width: 170px">Berat (kg)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($jenisKertas as $j)
                                    <tr>
                                        <td>{{ $j->nama }}</td>
                                        <td>Rp {{ number_format($j->harga_per_kg, 0, ',', '.') }}</td>
                                        <td>
                                            <input type="number" step="0.1" min="0"
                                                   name="berat[{{ $j->id }}]"
                                                   class="form-control"
                                                   value="{{ old('berat.' . $j->id) }}">
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">Belum ada jenis kertas. Hubungi admin.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto kertas (opsional, maks 2 MB)</label>
                        <input type="file" id="foto" name="foto" accept="image/*"
                               class="form-control @error('foto') is-invalid @enderror">
                        @error('foto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <img id="preview" class="img-thumbnail mt-2 d-none" style="max-height: 180px" alt="Pratinjau foto">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">Ajukan Setoran</button>
                        <a href="{{ route('setoran.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('foto').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const img = document.getElementById('preview');
        if (file) {
            img.src = URL.createObjectURL(file);
            img.classList.remove('d-none');
        } else {
            img.classList.add('d-none');
        }
    });
</script>
@endpush
