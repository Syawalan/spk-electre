<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Questionnaire;
use App\Models\User;

class QuestionnaireSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();

        Questionnaire::updateOrCreate(
            ['id' => 1],
            [
                'user_id' => $admin->id,
                'purpose' => 'Penilaian dan Pemilihan Vendor Web Developer Terbaik',
            ]
        );
    }
}