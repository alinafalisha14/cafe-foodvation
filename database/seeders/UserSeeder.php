<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin Resto (TODO: samakan email/password dummy ini dengan Hani)
        User::updateOrCreate(
    ['email' => 'admin@foodvation.test'],
    [
        'name' => 'Admin Resto',
        'password' => Hash::make('password123'), // atau samakan dengan 'password'
        'role' => 'admin_resto',
    ]
);

User::updateOrCreate(
    ['email' => 'pelanggan@foodvation.test'],
    [
        'name' => 'Pelanggan Demo',
        'password' => Hash::make('password123'),
        'role' => 'pelanggan',
    ]
);
    }
}