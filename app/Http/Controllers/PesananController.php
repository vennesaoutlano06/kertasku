<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PesananController extends Controller
{
    /** Customer atau admin membuat pesanan setoran baru. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'tipe_customer' => ['required', Rule::in(config('layanan.tipe_customer'))],
            'nama_customer' => ['required', 'string', 'max:100'],
            'metode'        => ['required', Rule::in(config('layanan.metode'))],
            'area'          => ['required', Rule::in(config('layanan.area'))],
            'alamat'        => ['required', 'string', 'max:500'],
            'jenis_bahan'   => ['required', Rule::exists('harga_bahan', 'nama')],
            'berat'         => ['required', 'numeric', 'min:1', 'max:100000'],
        ]);

        $data['user_id']        = $request->user()->id;
        $data['estimasi_nilai'] = PesananService::hitungEstimasi($data['jenis_bahan'], (float) $data['berat']);
        $data['status']         = 'menunggu';

        $pesanan = Pesanan::create($data);
        PesananService::pesanPesananBaru($pesanan);

        return back()->with('success', "Pesanan {$pesanan->kode} berhasil dibuat. Taksiran nilai {$pesanan->estimasi_rupiah}.");
    }

    /** Admin mengubah status secara manual. */
    public function ubahStatus(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'status' => ['required', Rule::in(config('layanan.status'))],
        ]);

        PesananService::ubahStatus($pesanan, $request->status, 'Admin (Manual)');

        return back()->with('success', "Status {$pesanan->kode} diubah menjadi " . ucfirst($request->status) . '.');
    }

    /** Admin menghapus pesanan. */
    public function destroy(Pesanan $pesanan)
    {
        $kode = $pesanan->kode;
        $pesanan->delete();

        return back()->with('success', "Pesanan {$kode} dihapus.");
    }
}
