<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@dusat.com'],
            [
                'name' => 'Admin Dusat',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // Buat Kategori Awal sesuai desain
        $categories = ['Horror', 'Puzzle', 'Arcade', 'RPG'];
        foreach ($categories as $cat) {
            Category::firstOrCreate(['nama_kategori' => $cat]);
        }
    }
}