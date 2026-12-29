@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<div class="max-w-md mx-auto mt-4 sm:mt-10">
    <x-card title="Daftar Akun Customer" subtitle="Buat akun untuk membuat pesanan setoran kertas.">
        <form method="POST" action="{{ url('/register') }}" class="space-y-4">
            @csrf
            <div>
                <label class="label">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="input">
            </div>
            <div>
                <label class="label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="input">
            </div>
            <div>
                <label class="label">No. HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="input" placeholder="08xxxxxxxxxx">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="label">Password</label>
                    <input type="password" name="password" required class="input">
                </div>
                <div>
                    <label class="label">Ulangi Password</label>
                    <input type="password" name="password_confirmation" required class="input">
                </div>
            </div>
            <button type="submit" class="btn-dark w-full py-3">Daftar</button>
        </form>
        @if (Route::has('login'))
            <p class="text-xs text-slate-500 text-center mt-4">Sudah punya akun?
                <a href="{{ route('login') }}" class="text-emerald-700 font-semibold hover:underline">Masuk</a>
            </p>
        @endif
    </x-card>
</div>
@endsection
