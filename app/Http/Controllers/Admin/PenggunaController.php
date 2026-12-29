<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function index()
    {
        $pengguna = User::orderBy('name')->get();

        return view('pengguna.index', compact('pengguna'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role'     => ['required', Rule::in(['user', 'admin'])],
        ]);

        $user = new User();
        $user->forceFill([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => $data['role'],
        ])->save();

        return back()->with('success', "Akun {$user->name} berhasil ditambahkan.");
    }

    /** Aktifkan / nonaktifkan akun. */
    public function toggle(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Kamu tidak bisa menonaktifkan akunmu sendiri.');
        }

        $aktifSekarang = (int) ($user->aktif ?? 1) === 1;
        $user->forceFill(['aktif' => ! $aktifSekarang])->save();

        return back()->with('success', 'Akun ' . $user->name . ($aktifSekarang ? ' dinonaktifkan.' : ' diaktifkan.'));
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }

        try {
            $user->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Akun ini masih punya data lain, jadi tidak bisa dihapus. Nonaktifkan saja.');
        }

        return back()->with('success', 'Akun dihapus.');
    }
}
