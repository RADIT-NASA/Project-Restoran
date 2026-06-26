<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat user admin
        User::create([
            'name' => 'Admin Kantin',
            'username' => 'admin',
            'password' => Hash::make('1234567'), // Password: 1234567
            'role' => 'admin'
        ]);

        // Buat user pembeli/customer
        User::create([
            'name' => 'Pembeli',
            'username' => 'pembeli',
            'password' => Hash::make('12345'), // Password: 12345
            'role' => 'customer'
        ]);

        echo "✅ User admin dan pembeli berhasil dibuat!\n";
    }
}