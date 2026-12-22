@extends('layouts.app')

@section('content')
@php
    // Data contoh, nanti diganti data dari database
    $statistik = [
        'Total setoran' => '48 transaksi',
        'Berat kertas' => '312 kg',
        'Saldo nasabah' => 'Rp624.000',
        'Total penarikan' => 'Rp210.000',
    ];
    $bulan = ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $berat = [28, 41, 39, 55, 67, 82];
@endphp

<h2 class="text-success fw-bold">Dashboard Admin KertasKu</h2>
<p>Halo <strong>{{ auth()->user()->name }}</strong>. Angka di bawah masih data contoh.</p>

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

<div class="card border-success mb-3">
    <div class="card-body">
        <h5 class="text-success">Berat kertas per bulan (kg)</h5>
        <div style="height: 300px">
            <canvas id="grafik"></canvas>
        </div>
    </div>
</div>

<a href="{{ route('admin.users.index') }}" class="btn btn-success">Kelola Pengguna</a>
<a href="{{ route('admin.setoran.index') }}" class="btn btn-outline-success">Verifikasi Setoran</a>
<a href="{{ route('admin.penarikan.index') }}" class="btn btn-outline-success">Penarikan</a>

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
