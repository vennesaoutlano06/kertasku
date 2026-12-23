<?php

namespace App\Http\Controllers;

use App\Exports\LaporanExport;
use App\Models\Setoran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.laporan.index', $this->data($request));
    }

    public function pdf(Request $request)
    {
        return Pdf::loadView('admin.laporan.cetak', $this->data($request))
            ->download('laporan-setoran.pdf');
    }

    public function excel(Request $request)
    {
        return Excel::download(new LaporanExport($this->data($request)), 'laporan-setoran.xlsx');
    }

    private function data(Request $request): array
    {
        $request->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date']);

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

        return compact('setoran', 'dari', 'sampai', 'totalBerat', 'totalNilai');
    }
}
