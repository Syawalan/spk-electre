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
        // Account Admin
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator SPK',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Account User / Penilai
        User::updateOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'Syawalan Finanda',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );
    }
}