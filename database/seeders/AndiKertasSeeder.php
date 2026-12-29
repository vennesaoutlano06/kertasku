<?php

namespace Database\Seeders;

use App\Models\HargaBahan;
use App\Models\Pengaturan;
use App\Models\Pesanan;
use App\Models\User;
use App\Services\PesananService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AndiKertasSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Harga awal
        foreach (config('layanan.harga_awal') as $nama => $harga) {
            HargaBahan::firstOrCreate(['nama' => $nama], ['harga_per_kg' => $harga]);
        }

        // 2. Info website awal
        foreach (config('layanan.pengaturan') as $kunci => $nilai) {
            Pengaturan::firstOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
        }

        // 3. Akun contoh (password: password)
        $admin = $this->akun('Admin Utama', 'admin@kertasku.test', 'admin');
        $budi  = $this->akun('Budi Santoso', 'budi@kertasku.test', 'user');
        $cv    = $this->akun('CV Karya Mandiri', 'karyamandiri@kertasku.test', 'user');

        // 4. Pesanan contoh (hanya dibuat kalau belum ada pesanan sama sekali)
        if (Pesanan::count() === 0) {
            $contoh = [
                [$cv,   'Instansi',     'Pick Up',     'Waru, Sidoarjo',    'Jl. Brigjen Katamso No. 12, Waru',   'Kardus',             120, 'selesai'],
                [$cv,   'Instansi',     'Pick Up',     'Rungkut, Surabaya', 'Jl. Rungkut Industri III No. 8',     'Kertas HVS / Arsip',  85, 'ditimbang'],
                [$budi, 'Perseorangan', 'Pengantaran', 'Sedati, Sidoarjo',  'Gudang KertasKu Sedati',             'Koran Bekas',         40, 'menunggu'],
            ];

            foreach ($contoh as [$user, $tipe, $metode, $area, $alamat, $bahan, $berat, $status]) {
                $p = Pesanan::create([
                    'user_id'        => $user->id,
                    'nama_customer'  => $user->name,
                    'tipe_customer'  => $tipe,
                    'metode'         => $metode,
                    'area'           => $area,
                    'alamat'         => $alamat,
                    'jenis_bahan'    => $bahan,
                    'berat'          => $berat,
                    'estimasi_nilai' => PesananService::hitungEstimasi($bahan, $berat),
                    'status'         => $status,
                ]);
                PesananService::pesanPesananBaru($p);
            }
        }
    }

    private function akun(string $nama, string $email, string $role): User
    {
        $user = User::firstOrNew(['email' => $email]);

        if (! $user->exists) {
            $data = [
                'name'     => $nama,
                'password' => Hash::make('password'),
                'role'     => $role,
            ];
            if (Schema::hasColumn('users', 'no_hp')) {
                $data['no_hp'] = '081234567890';
            }
            $user->forceFill($data)->save();
        }

        return $user;
    }
}
