@extends('layouts.kertasku')

@section('title', 'Riwayat Setoran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Riwayat Setoran</h4>
    <a href="{{ route('setoran.create') }}" class="btn btn-success">+ Ajukan Setoran</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <p class="mb-0 text-muted">Jumlah setoran kamu: {{ $setoran->count() }}</p>
    </div>
</div>
@endsection
