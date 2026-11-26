<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $aira = User::create(['name' => 'Aira', 'email' => 'aira@email.com']);
        User::create(['name' => 'Budi', 'email' => 'budi@email.com']);

        // Koleksi awal Aira: Violet Evergarden (2), Your Lie in April (3), Crash Landing on You (6).
        // MediaSeeder harus dijalankan lebih dulu (lihat DatabaseSeeder).
        $aira->media()->attach([2, 3, 6]);
    }
}
