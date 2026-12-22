@extends('layouts.app')

@section('title', 'Dashboard User - KertasKu')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold">Selamat Datang, {{ auth()->user()->name }}</h4>
        <p class="text-muted mb-3">Anda masuk sebagai <strong>User</strong> (Nasabah KertasKu).</p>
        <ul class="list-group list-group-flush">
            <li class="list-group-item">Email: {{ auth()->user()->email }}</li>
            <li class="list-group-item">No. HP: {{ auth()->user()->no_hp ?? '-' }}</li>
            <li class="list-group-item">Role: {{ auth()->user()->role }}</li>
        </ul>
    </div>
</div>
@endsection