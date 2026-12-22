<?php

namespace App\Http\Controllers;

use App\Models\Setoran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SetoranController extends Controller
{
    // Riwayat setoran milik user yang sedang login
    public function index()
    {
        $setoran = Setoran::with('detail')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        // Peta id => nama jenis kertas, dipakai view untuk menampilkan nama
        $namaJenis = DB::table('jenis_kertas')->pluck('nama', 'id');

        return view('setoran.index', compact('setoran', 'namaJenis'));
    }

    // Form ajukan setoran
    public function create()
    {
        // Nanti diganti JenisKertas::orderBy('nama')->get() kalau model Tegar sudah masuk main
        $jenisKertas = DB::table('jenis_kertas')->orderBy('nama')->get();

        return view('setoran.create', compact('jenisKertas'));
    }

    // Simpan setoran baru
    public function store(Request $request)
    {
        $request->validate([
            'tanggal'  => ['required', 'date'],
            'foto'     => ['nullable', 'image', 'max:2048'],
            'berat'    => ['required', 'array'],
            'berat.*'  => ['nullable', 'numeric', 'min:0'],
        ]);

        // Ambil hanya jenis kertas yang beratnya diisi (> 0) dan memang ada di database
        $idValid = DB::table('jenis_kertas')->pluck('id')->all();
        $berat = collect($request->berat)
            ->filter(fn ($kg) => $kg !== null && $kg > 0)
            ->only($idValid);

        if ($berat->isEmpty()) {
            return back()
                ->withErrors(['berat' => 'Isi berat minimal untuk satu jenis kertas.'])
                ->withInput();
        }

        $fotoPath = $request->hasFile('foto')
            ? $request->file('foto')->store('setoran', 'public')
            : null;

        DB::transaction(function () use ($request, $berat, $fotoPath) {
            $setoran = Setoran::create([
                'user_id' => Auth::id(),
                'tanggal' => $request->tanggal,
                'foto'    => $fotoPath,
                'status'  => 'menunggu',
            ]);

            foreach ($berat as $jenisId => $kg) {
                $setoran->detail()->create([
                    'jenis_kertas_id' => $jenisId,
                    'berat_estimasi'  => $kg,
                ]);
            }
        });

        return redirect()
            ->route('setoran.index')
            ->with('success', 'Setoran berhasil diajukan, menunggu verifikasi admin.');
    }
}
