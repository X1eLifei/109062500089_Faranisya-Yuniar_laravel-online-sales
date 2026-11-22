<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            // MasterDataSeeder::class, // [SEMENTARA M1] Aktifkan kembali di M3.9
        ]);
    }
}