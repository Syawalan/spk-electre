<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'], // cek email agar tidak duplikat
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password123'), // ganti dengan password aman
                'role' => 'admin',
            ]
        );
    }
}
