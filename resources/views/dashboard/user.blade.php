@extends('layouts.app')

@section('title', 'Dashboard User - KertasKu')

@section('content')
<h2 class="text-success fw-bold">Selamat Datang, {{ auth()->user()->name }}</h2>
<p>Berikut ringkasan setoran dan saldo kamu.</p>

<div class="row g-3 mb-3">
    @foreach ($statistik as $label => $nilai)
        <div class="col-sm-6 col-lg-3">
            <div class="card border-success h-100">
                <div class="card-body">
                    <div>{{ $label }}</div>
                    <div class="fs-4 fw-bold text-success">{{ $nilai }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

@include('dashboard.dampak', ['kg' => $totalBerat])

<div class="card border-success mb-3">
    <div class="card-body">
        <h5 class="text-success">Berat kertas per bulan (kg)</h5>
        <div style="height: 300px">
            <canvas id="grafik"></canvas>
        </div>
    </div>
</div>

<div class="mb-3">
    <a href="{{ route('setoran.create') }}" class="btn btn-success">Setor Kertas</a>
    <a href="{{ route('setoran.index') }}" class="btn btn-outline-success">Riwayat Setoran</a>
    <a href="{{ route('saldo.index') }}" class="btn btn-outline-success">Saldo</a>
    <a href="{{ route('penarikan.index') }}" class="btn btn-outline-success">Penarikan</a>
</div>

<div class="card border-success">
    <ul class="list-group list-group-flush">
        <li class="list-group-item">Email: {{ auth()->user()->email }}</li>
        <li class="list-group-item">No. HP: {{ auth()->user()->no_hp ?? '-' }}</li>
        <li class="list-group-item">Role: {{ auth()->user()->role }}</li>
    </ul>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('grafik'), {
        type: 'bar',
        data: {
            labels: @json($bulan),
            datasets: [{ label: 'Berat (kg)', data: @json($berat), backgroundColor: '#198754' }]
        },
        options: { maintainAspectRatio: false }
    });
</script>
@endsection
