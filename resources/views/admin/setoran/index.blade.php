@extends('layouts.kertasku')

@section('title', 'Verifikasi Setoran')

@section('content')
<h4 class="mb-3">Verifikasi Setoran</h4>

<ul class="nav nav-pills mb-3">
    @foreach (['menunggu' => 'Menunggu', 'terverifikasi' => 'Terverifikasi', 'ditolak' => 'Ditolak', 'semua' => 'Semua'] as $key => $label)
        <li class="nav-item">
            <a class="nav-link {{ $status === $key ? 'active' : '' }}"
               href="{{ route('admin.setoran.index', ['status' => $key]) }}">{{ $label }}</a>
        </li>
    @endforeach
</ul>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Tanggal</th>
                    <th>Penyetor</th>
                    <th>Estimasi berat</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($setoran as $s)
                    <tr>
                        <td>{{ $s->id }}</td>
                        <td>{{ $s->tanggal->format('d-m-Y') }}</td>
                        <td>{{ $s->user->name }}</td>
                        <td>{{ $s->detail->sum('berat_estimasi') }} kg</td>
                        <td>
                            @php
                                $warna = [
                                    'menunggu'      => 'warning text-dark',
                                    'terverifikasi' => 'success',
                                    'ditolak'       => 'danger',
                                ][$s->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $warna }}">{{ ucfirst($s->status) }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.setoran.show', $s) }}" class="btn btn-sm btn-outline-success">
                                {{ $s->status === 'menunggu' ? 'Periksa' : 'Lihat' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Tidak ada setoran pada kategori ini.</td>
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
