<?php

namespace App\Services;

use App\Models\HargaBahan;
use App\Models\Pesan;
use App\Models\Pesanan;

/**
 * Semua aturan "pintar" ada di sini supaya dipakai bersama:
 * hitung taksiran nilai, kirim pesan personal, ubah status.
 */
class PesananService
{
    public static function rupiah(int|float $angka): string
    {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }

    /** Taksiran nilai beli = berat x harga per kg saat ini. */
    public static function hitungEstimasi(string $bahan, float $berat): int
    {
        $harga = HargaBahan::where('nama', $bahan)->value('harga_per_kg') ?? 0;

        return (int) round($harga * $berat);
    }

    /** Kirim satu pesan personal ke seorang user. */
    public static function kirimPesan(int $userId, ?int $pesananId, string $isi): Pesan
    {
        return Pesan::create([
            'user_id'    => $userId,
            'pesanan_id' => $pesananId,
            'isi'        => $isi,
            'dibaca'     => false,
        ]);
    }

    /** Pesan otomatis saat pesanan baru dibuat. */
    public static function pesanPesananBaru(Pesanan $p): void
    {
        self::kirimPesan(
            $p->user_id,
            $p->id,
            "Halo {$p->nama_customer}, pesanan {$p->kode} ({$p->jenis_bahan}, {$p->berat_teks} kg - {$p->metode}) "
            . "berhasil diterima dengan taksiran nilai {$p->estimasi_rupiah}."
        );
    }

    /**
     * Ubah status pesanan lalu kirim pesan personal ke pemiliknya.
     * $sumber: 'Admin (Manual)' atau 'Sistem Otomatis'.
     */
    public static function ubahStatus(Pesanan $p, string $baru, string $sumber = 'Admin (Manual)'): bool
    {
        if ($p->status === $baru) {
            return false;
        }

        $p->update(['status' => $baru]);
        $label = ucfirst($baru);

        if ($sumber === 'Sistem Otomatis') {
            $isi = "[Sistem Otomatis] Progres pesanan {$p->kode} ({$p->jenis_bahan}) otomatis diperbarui menjadi \"{$label}\". "
                 . "Perkiraan nilai: {$p->estimasi_rupiah}.";
        } else {
            $isi = "[Update {$sumber}] Status pesanan {$p->kode} ({$p->nama_customer}) berubah menjadi \"{$label}\". "
                 . "Estimasi nilai: {$p->estimasi_rupiah}.";
        }

        self::kirimPesan($p->user_id, $p->id, $isi);

        return true;
    }

    /** Majukan satu pesanan ke status berikutnya (menunggu > dijemput > ditimbang > selesai). */
    public static function majukan(Pesanan $p, string $sumber = 'Sistem Otomatis'): bool
    {
        $alur = config('layanan.status');
        $posisi = array_search($p->status, $alur, true);

        if ($posisi === false || $posisi >= count($alur) - 1) {
            return false;
        }

        return self::ubahStatus($p, $alur[$posisi + 1], $sumber);
    }

    /**
     * Majukan banyak pesanan sekaligus. Mengembalikan jumlah yang diubah.
     * $semua = true  : semua pesanan yang belum selesai (untuk tombol demo)
     * $semua = false : hanya yang sudah diam lebih dari 'auto_update_menit' menit
     */
    public static function majukanSemua(bool $semua = true): int
    {
        $query = Pesanan::where('status', '!=', 'selesai');

        if (! $semua) {
            $query->where('updated_at', '<=', now()->subMinutes((int) config('layanan.auto_update_menit', 30)));
        }

        $jumlah = 0;
        foreach ($query->get() as $p) {
            if (self::majukan($p)) {
                $jumlah++;
            }
        }

        return $jumlah;
    }
}
