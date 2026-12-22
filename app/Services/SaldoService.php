<?php

namespace App\Services;

use App\Models\Penarikan;
use App\Models\SaldoMutasi;

class SaldoService
{
    /** Saldo user = total masuk - total keluar. */
    public static function saldo(int $userId): int
    {
        $masuk = SaldoMutasi::where('user_id', $userId)->where('tipe', 'masuk')->sum('jumlah');
        $keluar = SaldoMutasi::where('user_id', $userId)->where('tipe', 'keluar')->sum('jumlah');

        return (int) ($masuk - $keluar);
    }

    /** Saldo yang masih boleh diajukan = saldo - penarikan yang masih menunggu. */
    public static function saldoTersedia(int $userId): int
    {
        $ditahan = Penarikan::where('user_id', $userId)->where('status', 'menunggu')->sum('jumlah');

        return self::saldo($userId) - (int) $ditahan;
    }

    /** Tambah saldo. Dipanggil saat setoran diverifikasi. */
    public static function tambah(int $userId, int $jumlah, string $keterangan): SaldoMutasi
    {
        return SaldoMutasi::create([
            'user_id' => $userId,
            'tipe' => 'masuk',
            'jumlah' => $jumlah,
            'keterangan' => $keterangan,
            'tanggal' => now()->toDateString(),
        ]);
    }

    /** Kurangi saldo. Dipanggil saat penarikan disetujui. */
    public static function kurangi(int $userId, int $jumlah, string $keterangan): SaldoMutasi
    {
        return SaldoMutasi::create([
            'user_id' => $userId,
            'tipe' => 'keluar',
            'jumlah' => $jumlah,
            'keterangan' => $keterangan,
            'tanggal' => now()->toDateString(),
        ]);
    }
}
