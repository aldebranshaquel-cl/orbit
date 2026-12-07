<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // UserSeeder untuk membuat akun admin dan user.
        // KategoriSeeder dijalankan sebelum GameSeeder.
        $this->call([
            UserSeeder::class,
            KategoriSeeder::class,
            GameSeeder::class,
        ]);
    }
}