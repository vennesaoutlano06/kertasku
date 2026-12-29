@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="max-w-md mx-auto mt-4 sm:mt-10">
    <x-card title="Masuk ke KertasKu" subtitle="Gunakan email dan password akunmu.">
        <form method="POST" action="{{ url('/login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="input" placeholder="nama@email.com">
            </div>
            <div>
                <label class="label">Password</label>
                <input type="password" name="password" required class="input" placeholder="Password">
            </div>
            <button type="submit" class="btn-dark w-full py-3">Masuk</button>
        </form>
        @if (Route::has('register'))
            <p class="text-xs text-slate-500 text-center mt-4">Belum punya akun?
                <a href="{{ route('register') }}" class="text-emerald-700 font-semibold hover:underline">Daftar di sini</a>
            </p>
        @endif
    </x-card>
</div>
@endsection
