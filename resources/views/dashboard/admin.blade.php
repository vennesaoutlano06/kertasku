@extends('layouts.app')

@section('title', 'Dashboard Admin - KertasKu')

@section('content')
<div class="card shadow-sm border-success">
    <div class="card-body">
        <h4 class="fw-bold text-success">Dashboard Admin KertasKu</h4>
        <p class="text-muted mb-3">Halo <strong>{{ auth()->user()->name }}</strong>, halaman ini dilindungi oleh <code>RoleMiddleware (role:admin)</code>.</p>
        <ul class="list-group list-group-flush mb-3"> {{-- <--- UBAH: tambahkan mb-3 --}}
            <li class="list-group-item">Email: {{ auth()->user()->email }}</li>
            <li class="list-group-item">Role: {{ auth()->user()->role }}</li>
        </ul>
        <a href="{{ route('admin.users.index') }}" class="btn btn-success">
        Kelola Pengguna
        </a>
        <a href="{{ route('jenis-kertas.index') }}" class="btn btn-success">Kelola Jenis Kertas</a>
    </div>
</div>
@endsection
