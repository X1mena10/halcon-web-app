<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@halcon.com'],
            [
                'name' => 'Admin Halcón',
                'password' => Hash::make('Admin1234!'),
                'role' => 'Administrator',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'ventas@halcon.com'],
            [
                'name' => 'Laura Ventas',
                'password' => Hash::make('Ventas1234!'),
                'role' => 'Sales',
                'is_active' => true,
            ]
        );
    }
}