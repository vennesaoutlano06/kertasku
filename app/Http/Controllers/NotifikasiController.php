<?php

namespace App\Http\Controllers;

use App\Models\Pesan;
use App\Services\PesananService;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    /** Tandai semua pesan milik user yang sedang login sebagai sudah dibaca. */
    public function baca(Request $request)
    {
        Pesan::where('user_id', $request->user()->id)->where('dibaca', false)->update(['dibaca' => true]);

        return response()->json(['ok' => true]);
    }

    /** Tombol "Simulasikan Auto-Update" (admin). */
    public function autoUpdate()
    {
        $jumlah = PesananService::majukanSemua(true);

        if ($jumlah > 0) {
            return back()->with('success', "Sistem otomatis memperbarui {$jumlah} pesanan dan mengirim pesan personal ke masing-masing user!");
        }

        return back()->with('error', 'Semua pesanan sudah berstatus Selesai.');
    }
}
