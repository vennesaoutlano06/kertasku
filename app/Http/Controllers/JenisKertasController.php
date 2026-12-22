<?php

namespace App\Http\Controllers;

use App\Models\JenisKertas;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class JenisKertasController extends Controller
{
    public function index()
    {
        $daftar = JenisKertas::orderBy('nama')->get();

        return view('jenis-kertas.index', compact('daftar'));
    }

    public function create()
    {
        return view('jenis-kertas.form', ['jenisKertas' => new JenisKertas()]);
    }

    public function store(Request $request)
    {
        JenisKertas::create($this->validasi($request));

        return redirect()->route('jenis-kertas.index')->with('sukses', 'Jenis kertas ditambahkan.');
    }

    public function edit(JenisKertas $jenisKertas)
    {
        return view('jenis-kertas.form', compact('jenisKertas'));
    }

    public function update(Request $request, JenisKertas $jenisKertas)
    {
        $jenisKertas->update($this->validasi($request));

        return redirect()->route('jenis-kertas.index')->with('sukses', 'Jenis kertas diperbarui.');
    }

    public function destroy(JenisKertas $jenisKertas)
    {
        try {
            $jenisKertas->delete();
        } catch (QueryException $e) {
            return back()->with('gagal', 'Tidak bisa dihapus, mungkin sudah dipakai pada setoran.');
        }

        return back()->with('sukses', 'Jenis kertas dihapus.');
    }

        private function validasi(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|string|max:100',
            'harga_per_kg' => 'required|integer|min:0|max:4294967295',
            'keterangan' => 'nullable|string',
        ], [
            'nama.required' => 'Nama jenis kertas wajib diisi.',
            'nama.max' => 'Nama maksimal 100 karakter.',
            'harga_per_kg.required' => 'Harga per kg wajib diisi.',
            'harga_per_kg.integer' => 'Harga harus berupa angka bulat.',
            'harga_per_kg.min' => 'Harga tidak boleh negatif.',
            'harga_per_kg.max' => 'Harga terlalu besar.',
        ]);
    }
}
