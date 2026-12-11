<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@gmail.com'],
            ['name' => 'Admin', 'password' => Hash::make('password123'), 'role' => 'admin']
        );

        // Role "user": hanya bisa melihat, tidak ada tombol tambah/edit/hapus
        User::updateOrCreate(
            ['email' => 'guest@gmail.com'],
            ['name' => 'Tamu', 'password' => Hash::make('password123'), 'role' => 'user']
        );
    }
}
