<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gamestore.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);
        
        // User biasa
        User::create([
            'name' => 'Regular User',
            'email' => 'user@gamestore.com',
            'password' => Hash::make('password'),
            'is_admin' => false,
        ]);
    }
}