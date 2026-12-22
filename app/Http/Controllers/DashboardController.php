<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        // Data contoh, nanti diganti query dari database
        $statistik = [
            'Total setoran' => '48 transaksi',
            'Berat kertas' => '312 kg',
            'Saldo nasabah' => 'Rp624.000',
            'Total penarikan' => 'Rp210.000',
        ];
        $bulan = ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $berat = [28, 41, 39, 55, 67, 82];

        return view('dashboard', compact('statistik', 'bulan', 'berat'));
    }
}
