<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PesananExport;
use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\PesananService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class RekapController extends Controller
{
    /** Ambil pesanan sesuai filter (dipakai halaman, Excel, dan PDF). */
    private function ambil(Request $request): Collection
    {
        $request->validate([
            'status' => ['nullable', Rule::in(config('layanan.status'))],
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
        ]);

        return Pesanan::query()
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->dari, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->sampai, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->latest()
            ->get();
    }

    public function index(Request $request)
    {
        $pesanan = $this->ambil($request);
        $ringkas = [
            'jumlah' => $pesanan->count(),
            'berat'  => $pesanan->sum('berat'),
            'nilai'  => PesananService::rupiah($pesanan->sum('estimasi_nilai')),
        ];

        return view('rekap.index', compact('pesanan', 'ringkas'));
    }

    public function excel(Request $request)
    {
        return Excel::download(
            new PesananExport($this->ambil($request)),
            'rekap-pesanan-' . now()->format('Ymd-His') . '.xlsx'
        );
    }

    public function pdf(Request $request)
    {
        $pesanan = $this->ambil($request);

        return Pdf::loadView('rekap.pdf', [
            'pesanan' => $pesanan,
            'status'  => $request->status,
            'dari'    => $request->dari,
            'sampai'  => $request->sampai,
            'total'   => PesananService::rupiah($pesanan->sum('estimasi_nilai')),
        ])->setPaper('a4', 'landscape')->download('rekap-pesanan-' . now()->format('Ymd-His') . '.pdf');
    }
}
