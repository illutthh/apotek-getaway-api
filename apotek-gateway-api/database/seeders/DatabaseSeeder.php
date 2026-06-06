<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Medicine;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Akun Admin
        User::create([
            'name' => 'Admin Hebat',
            'email' => 'admin@example.com',
            'password' => Hash::make('secret321'),
            'role' => 'admin'
        ]);

        // Buat Akun User Biasa
        User::create([
            'name' => 'User Cakep',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user'
        ]);

        // Tambah Data Obat Awal
        Medicine::create([
            'kode_obat' => 'OBT001',
            'nama_obat' => 'Amoxicillin 500mg',
            'stok' => 50,
            'harga' => 15000
        ]);
    }
}