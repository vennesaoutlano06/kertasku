<?php

namespace App\Http\Controllers;

use App\Models\Penarikan;
use App\Services\SaldoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenarikanController extends Controller
{
    private const MINIMAL = 10000; // ubah sesuai kesepakatan kelompok

    public function index()
    {
        $userId = Auth::id();

        return view('penarikan.index', [
            'saldo' => SaldoService::saldo($userId),
            'tersedia' => SaldoService::saldoTersedia($userId),
            'minimal' => self::MINIMAL,
            'riwayat' => Penarikan::where('user_id', $userId)->latest('id')->paginate(10),
        ]);
    }

    public function store(Request $request)
    {
        $userId = Auth::id();

        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:' . self::MINIMAL],
        ]);

        if ($data['jumlah'] > SaldoService::saldoTersedia($userId)) {
            return back()->withErrors(['jumlah' => 'Saldo tidak cukup.'])->withInput();
        }

        Penarikan::create([
            'user_id' => $userId,
            'jumlah' => $data['jumlah'],
            'status' => 'menunggu',
            'tanggal' => now()->toDateString(),
        ]);

        return redirect()->route('penarikan.index')->with('success', 'Pengajuan penarikan terkirim.');
    }
}
