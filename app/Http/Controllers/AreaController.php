<?php

namespace App\Http\Controllers;

use App\Models\KerjaSama;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AreaController extends Controller
{
    public function index()
    {
        $admin = auth()->check() && auth()->user()->role === 'admin';
        $pengajuan = $admin ? KerjaSama::latest()->get() : collect();

        return view('area', compact('admin', 'pengajuan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'instansi' => ['required', 'string', 'max:150'],
            'pic'      => ['required', 'string', 'max:100'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'volume'   => ['required', Rule::in(config('layanan.volume_kerja_sama'))],
        ]);

        KerjaSama::create($data);

        return back()->with('success', 'Pengajuan kerja sama berhasil dikirim!');
    }
}
