<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penarikan;
use App\Services\SaldoService;
use Illuminate\Support\Facades\DB;

class PenarikanController extends Controller
{
    public function index()
    {
        return view('admin.penarikan.index', [
            'penarikan' => Penarikan::with('user')->latest('id')->paginate(10),
        ]);
    }

    public function setujui(Penarikan $penarikan)
    {
        $hasil = DB::transaction(function () use ($penarikan) {
            $p = Penarikan::lockForUpdate()->find($penarikan->id);

            if ($p->status !== 'menunggu') {
                return 'Pengajuan ini sudah diproses.';
            }
            if (SaldoService::saldo($p->user_id) < $p->jumlah) {
                return 'Saldo user tidak cukup.';
            }

            $p->update(['status' => 'disetujui']);
            SaldoService::kurangi($p->user_id, $p->jumlah, 'Penarikan #' . $p->id);

            return null;
        });

        return $hasil
            ? back()->withErrors(['penarikan' => $hasil])
            : back()->with('success', 'Penarikan disetujui.');
    }

    public function tolak(Penarikan $penarikan)
    {
        if ($penarikan->status !== 'menunggu') {
            return back()->withErrors(['penarikan' => 'Pengajuan ini sudah diproses.']);
        }

        $penarikan->update(['status' => 'ditolak']);

        return back()->with('success', 'Penarikan ditolak.');
    }
}
