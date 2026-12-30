<?php

namespace App\Console\Commands;

use App\Services\PesananService;
use Illuminate\Console\Command;

class AutoUpdatePesanan extends Command
{
    protected $signature = 'pesanan:auto-update {--semua : Majukan semua pesanan tanpa menunggu waktu}';

    protected $description = 'Majukan status pesanan secara otomatis dan kirim pesan personal ke pemiliknya';

    public function handle(): int
    {
        $jumlah = PesananService::majukanSemua((bool) $this->option('semua'));
        $this->info("{$jumlah} pesanan diperbarui.");

        return self::SUCCESS;
    }
}
