<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Teacher (Guru)
        User::updateOrCreate(
            ['username' => 'guru'],
            [
                'name' => 'Guru RPL',
                'email' => 'guru@gmail.com',
                'password' => Hash::make('guru123'),
                'role' => 'teacher',
            ]
        );
    }
}
