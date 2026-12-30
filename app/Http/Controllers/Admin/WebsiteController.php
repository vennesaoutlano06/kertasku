<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HargaBahan;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function edit()
    {
        $harga = HargaBahan::orderBy('nama')->get();

        $info = [
            'banner' => Pengaturan::ambil('banner'),
            'alamat' => Pengaturan::ambil('alamat'),
            'jam'    => Pengaturan::ambil('jam'),
            'kontak' => Pengaturan::ambil('kontak'),
        ];

        return view('website.edit', compact('harga', 'info'));
    }

    public function updateHarga(Request $request)
    {
        $request->validate([
            'harga'   => ['required', 'array'],
            'harga.*' => ['required', 'integer', 'min:100', 'max:1000000'],
        ]);

        foreach ($request->harga as $id => $nilai) {
            HargaBahan::where('id', $id)->update(['harga_per_kg' => (int) $nilai]);
        }

        return back()->with('success', 'Daftar harga berhasil diperbarui!');
    }

    public function updateInfo(Request $request)
    {
        $data = $request->validate([
            'banner' => ['nullable', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:255'],
            'jam'    => ['required', 'string', 'max:255'],
            'kontak' => ['required', 'string', 'max:255'],
        ]);

        foreach ($data as $kunci => $nilai) {
            Pengaturan::simpan($kunci, $nilai);
        }

        return back()->with('success', 'Informasi website berhasil diperbarui!');
    }
}
