<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin Orbit Game
        User::create([
            'name' => 'Admin Orbit',
            'email' => 'admin@orbit.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        // Akun user Orbit Game
        User::create([
            'name' => 'Windah Basudara',
            'email' => 'windahkucing@orbit.test',
            'password' => 'password',
            'role' => 'user',
        ]);
    }
}
