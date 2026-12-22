<?php

namespace App\Http\Controllers;

use App\Models\SaldoMutasi;
use App\Services\SaldoService;
use Illuminate\Support\Facades\Auth;

class SaldoController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        return view('saldo.index', [
            'saldo' => SaldoService::saldo($userId),
            'mutasi' => SaldoMutasi::where('user_id', $userId)->latest('id')->paginate(10),
        ]);
    }
}
