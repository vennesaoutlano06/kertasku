<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setoran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VerifikasiSetoranController extends Controller
{
    // Sementara: cek admin di sini.
    // Ganti dengan middleware role dari Titus kalau sudah ada di main.
    private function pastikanAdmin(): void
    {
        abort_unless(Auth::user()?->role === 'admin', 403, 'Halaman ini hanya untuk admin.');
    }

    // Daftar setoran, bisa difilter per status
    public function index(Request $request)
    {
        $this->pastikanAdmin();

        $status = $request->query('status', 'menunggu');

        $setoran = Setoran::with(['user', 'detail'])
            ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.setoran.index', compact('setoran', 'status'));
    }

    // Halaman periksa satu setoran
    public function show(Setoran $setoran)
    {
        $this->pastikanAdmin();

        $setoran->load(['user', 'detail']);
        $jenis = DB::table('jenis_kertas')->get()->keyBy('id');

        return view('admin.setoran.show', compact('setoran', 'jenis'));
    }

    // Verifikasi: simpan berat aktual, hitung nilai, tambah saldo user
    public function verifikasi(Request $request, Setoran $setoran)
    {
        $this->pastikanAdmin();
        abort_unless($setoran->status === 'menunggu', 422, 'Setoran ini sudah diproses.');

        $request->validate([
            'berat_aktual'   => ['required', 'array'],
            'berat_aktual.*' => ['required', 'numeric', 'min:0'],
            'catatan_admin'  => ['nullable', 'string', 'max:500'],
        ]);

        if (collect($request->berat_aktual)->sum() <= 0) {
            return back()
                ->withErrors(['berat_aktual' => 'Total berat aktual tidak boleh nol. Gunakan tombol Tolak kalau kertas tidak layak.'])
                ->withInput();
        }

        DB::transaction(function () use ($request, $setoran) {
            $harga = DB::table('jenis_kertas')->pluck('harga_per_kg', 'id');
            $total = 0;

            foreach ($setoran->detail as $d) {
                $kg = (float) ($request->berat_aktual[$d->id] ?? 0);
                $subtotal = (int) round($kg * ($harga[$d->jenis_kertas_id] ?? 0));

                $d->update(['berat_aktual' => $kg, 'subtotal' => $subtotal]);
                $total += $subtotal;
            }

            $setoran->update([
                'status'        => 'terverifikasi',
                'total_nilai'   => $total,
                'catatan_admin' => $request->catatan_admin,
            ]);

            // Catat saldo masuk (tabel saldo_mutasi dikelola George).
            // Setelah model SaldoMutasi masuk main, boleh diganti SaldoMutasi::create([...])
            DB::table('saldo_mutasi')->insert([
                'user_id'    => $setoran->user_id,
                'tipe'       => 'masuk',
                'jumlah'     => $total,
                'keterangan' => 'Setoran #' . $setoran->id,
                'tanggal'    => now()->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.setoran.index')
            ->with('success', "Setoran #{$setoran->id} berhasil diverifikasi.");
    }

    // Tolak setoran dengan alasan
    public function tolak(Request $request, Setoran $setoran)
    {
        $this->pastikanAdmin();
        abort_unless($setoran->status === 'menunggu', 422, 'Setoran ini sudah diproses.');

        $request->validate([
            'catatan_admin' => ['required', 'string', 'max:500'],
        ]);

        $setoran->update([
            'status'        => 'ditolak',
            'total_nilai'   => 0,
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()
            ->route('admin.setoran.index')
            ->with('success', "Setoran #{$setoran->id} ditolak.");
    }
}
