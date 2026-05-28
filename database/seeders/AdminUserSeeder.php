<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin UrbanEscape',
            'email' => 'admin@urbanescape.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Create Regular User (for testing)
        User::create([
            'name' => 'Radhiya Astifa',
            'email' => 'radhiya@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'user',
        ]);
    }
}
