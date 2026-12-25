<?php

namespace App\Http\Controllers;

use App\Models\DetailSetoran;
use App\Models\Penarikan;
use App\Models\SaldoMutasi;
use App\Models\Setoran;

class DashboardController extends Controller
{
    public function admin()
    {
        $berhasil = fn ($q) => $q->where('status', 'terverifikasi');

        $totalSetoran = Setoran::where('status', 'terverifikasi')->count();
        $totalBerat = DetailSetoran::whereHas('setoran', $berhasil)->sum('berat_aktual');
        $saldo = SaldoMutasi::where('tipe', 'masuk')->sum('jumlah')
            - SaldoMutasi::where('tipe', 'keluar')->sum('jumlah');
        $penarikan = Penarikan::where('status', 'disetujui')->sum('jumlah');

        $statistik = [
            'Setoran terverifikasi' => $totalSetoran . ' transaksi',
            'Berat kertas' => number_format($totalBerat, 2, ',', '.') . ' kg',
            'Saldo nasabah' => 'Rp' . number_format($saldo, 0, ',', '.'),
            'Total penarikan' => 'Rp' . number_format($penarikan, 0, ',', '.'),
        ];

        // Berat per bulan, 6 bulan terakhir
        $bulan = [];
        $berat = [];
        for ($i = 5; $i >= 0; $i--) {
            $awal = now()->startOfMonth()->subMonths($i);
            $bulan[] = $awal->locale('id')->translatedFormat('M Y');
            $berat[] = (float) DetailSetoran::whereHas('setoran', fn ($q) => $q
                ->where('status', 'terverifikasi')
                ->whereDate('tanggal', '>=', $awal->toDateString())
                ->whereDate('tanggal', '<=', $awal->copy()->endOfMonth()->toDateString())
            )->sum('berat_aktual');
        }

                return view('dashboard.admin', compact('statistik', 'bulan', 'berat', 'totalBerat'));
    }

        public function user()
    {
        $id = auth()->id();

        $berat = fn () => DetailSetoran::whereHas('setoran', fn ($q) => $q
            ->where('user_id', $id)
            ->where('status', 'terverifikasi'));

        $saldo = SaldoMutasi::where('user_id', $id)->where('tipe', 'masuk')->sum('jumlah')
            - SaldoMutasi::where('user_id', $id)->where('tipe', 'keluar')->sum('jumlah');

        $statistik = [
            'Saldo' => 'Rp' . number_format($saldo, 0, ',', '.'),
            'Setoran terverifikasi' => Setoran::where('user_id', $id)->where('status', 'terverifikasi')->count() . ' transaksi',
            'Berat kertas' => number_format($berat()->sum('berat_aktual'), 2, ',', '.') . ' kg',
            'Menunggu verifikasi' => Setoran::where('user_id', $id)->where('status', 'menunggu')->count() . ' setoran',
        ];

        $bulan = [];
        $data = [];
        for ($i = 5; $i >= 0; $i--) {
            $awal = now()->startOfMonth()->subMonths($i);
            $bulan[] = $awal->locale('id')->translatedFormat('M Y');
            $data[] = (float) $berat()->whereHas('setoran', fn ($q) => $q
                ->whereDate('tanggal', '>=', $awal->toDateString())
                ->whereDate('tanggal', '<=', $awal->copy()->endOfMonth()->toDateString())
            )->sum('berat_aktual');
        }

                return view('dashboard.user', ['statistik' => $statistik, 'bulan' => $bulan, 'berat' => $data, 'totalBerat' => $berat()->sum('berat_aktual')]);
    }
}
