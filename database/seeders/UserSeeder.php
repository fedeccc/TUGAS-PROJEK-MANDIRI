<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user - only create admin for system management
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('adminId'),
            'role' => 'admin',
        ]);

        // Note: Regular users will be created through registration only
        // No fake/example users will be seeded
    }
}
