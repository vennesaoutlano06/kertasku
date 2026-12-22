<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kertasku.com'],
            [
                'name' => 'Admin KertasKu',
                'password' => 'adminkertasku123',
                'role' => 'admin',
                'no_hp' => '081234567890',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@kertasku.com'],
            [
                'name' => 'User Contoh',
                'password' => 'password123',
                'role' => 'user',
                'no_hp' => '081298765432',
            ]
        );
    }
}