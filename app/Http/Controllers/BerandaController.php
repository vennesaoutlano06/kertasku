<?php

namespace App\Http\Controllers;

use App\Models\HargaBahan;
use App\Models\Pesanan;
use App\Services\PesananService;

class BerandaController extends Controller
{
    public function index()
    {
        $user  = auth()->user();
        $admin = $user->role === 'admin';

        $pesanan = Pesanan::latest()
            ->when(! $admin, fn ($q) => $q->where('user_id', $user->id))
            ->get();

        $harga = HargaBahan::orderBy('nama')->get();

        $statistik = [
            'total'    => $pesanan->count(),
            'berat'    => $pesanan->sum('berat'),
            'nilai'    => PesananService::rupiah($pesanan->sum('estimasi_nilai')),
            'menunggu' => $pesanan->where('status', 'menunggu')->count(),
        ];

        $grafik = [
            'label' => $harga->pluck('nama')->values(),
            'data'  => $harga->map(fn ($h) => (float) $pesanan->where('jenis_bahan', $h->nama)->sum('berat'))->values(),
        ];

        return view('beranda', compact('pesanan', 'harga', 'statistik', 'grafik', 'admin'));
    }
}
