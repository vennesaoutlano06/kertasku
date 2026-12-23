<?php

namespace App\Http\Controllers;

use App\Models\Setoran;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date',
        ]);

        $dari = $request->query('dari') ?: now()->startOfMonth()->toDateString();
        $sampai = $request->query('sampai') ?: now()->toDateString();

        $setoran = Setoran::with('user')
            ->withSum('detail', 'berat_aktual')
            ->where('status', 'terverifikasi')
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->orderBy('tanggal')
            ->get();

        $totalBerat = $setoran->sum('detail_sum_berat_aktual');
        $totalNilai = $setoran->sum('total_nilai');

        return view('admin.laporan.index', compact('setoran', 'dari', 'sampai', 'totalBerat', 'totalNilai'));
    }
}
