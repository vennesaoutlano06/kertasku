@extends('layouts.kertasku')

@section('title', 'Riwayat Setoran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Riwayat Setoran</h4>
    <a href="{{ route('setoran.create') }}" class="btn btn-success">+ Ajukan Setoran</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Tanggal</th>
                    <th>Rincian kertas</th>
                    <th class="text-end">Total nilai</th>
                    <th>Status</th>
                    <th>Foto</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($setoran as $s)
                    <tr>
                        <td>{{ $s->id }}</td>
                        <td>{{ $s->tanggal->format('d-m-Y') }}</td>
                        <td>
                            @foreach ($s->detail as $d)
                                <div class="small">
                                    {{ $namaJenis[$d->jenis_kertas_id] ?? '-' }}:
                                    @if ($d->berat_aktual !== null)
                                        {{ $d->berat_aktual }} kg
                                        <span class="text-muted">(estimasi {{ $d->berat_estimasi }} kg)</span>
                                    @else
                                        {{ $d->berat_estimasi }} kg
                                        <span class="text-muted">(estimasi)</span>
                                    @endif
                                </div>
                            @endforeach
                        </td>
                        <td class="text-end">
                            @if ($s->status === 'terverifikasi')
                                Rp {{ number_format($s->total_nilai, 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @php
                                $warna = [
                                    'menunggu'      => 'warning text-dark',
                                    'terverifikasi' => 'success',
                                    'ditolak'       => 'danger',
                                ][$s->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $warna }}">{{ ucfirst($s->status) }}</span>
                            @if ($s->catatan_admin)
                                <div class="small text-muted mt-1">{{ $s->catatan_admin }}</div>
                            @endif
                        </td>
                        <td>
                            @if ($s->foto)
                                <a href="{{ asset('storage/' . $s->foto) }}" target="_blank">Lihat</a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada setoran. Klik "Ajukan Setoran" untuk memulai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $setoran->links('pagination::bootstrap-5') }}
</div>
@endsection
