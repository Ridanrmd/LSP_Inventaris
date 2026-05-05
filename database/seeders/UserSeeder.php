<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User Admin
        User::create([
            'name' => 'Admin Inventaris',
            'email' => 'admin@inventaris.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // User Petugas
        User::create([
            'name' => 'Petugas Logistik',
            'email' => 'petugas@inventaris.com',
            'password' => Hash::make('password123'),
            'role' => 'petugas',
            'email_verified_at' => now(),
        ]);

        // User Pengguna (Staf)
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@inventaris.com',
            'password' => Hash::make('password123'),
            'role' => 'pengguna',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@inventaris.com',
            'password' => Hash::make('password123'),
            'role' => 'pengguna',
            'email_verified_at' => now(),
        ]);
    }
}
