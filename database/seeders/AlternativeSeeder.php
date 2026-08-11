<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Alternative;
use App\Models\Questionnaire;
use App\Models\User;

class AlternativeSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();
        $questionnaire = Questionnaire::first();

        $alternatives = [
            [
                'name' => 'Kandidat / Vendor Alpha',
                'description' => 'Penyedia jasa berpengalaman di bidang Full-Stack Web Development.',
                'questionnaire_id' => $questionnaire->id,
                'created_by' => $admin->id,
            ],
            [
                'name' => 'Kandidat / Vendor Beta',
                'description' => 'Tim pengembang fokus pada optimasi database dan backend.',
                'questionnaire_id' => $questionnaire->id,
                'created_by' => $admin->id,
            ],
            [
                'name' => 'Kandidat / Vendor Gamma',
                'description' => 'Agensi kreatif spesialis antarmuka pengguna (UI/UX) dan web responsif.',
                'questionnaire_id' => $questionnaire->id,
                'created_by' => $admin->id,
            ],
            [
                'name' => 'Kandidat / Vendor Delta',
                'description' => 'Pengembang independen dengan portofolio proyek SPK berbasis algoritma.',
                'questionnaire_id' => $questionnaire->id,
                'created_by' => $admin->id,
            ],
        ];

        foreach ($alternatives as $item) {
            Alternative::updateOrCreate(
                [
                    'name' => $item['name'],
                    'questionnaire_id' => $item['questionnaire_id'],
                ],
                $item
            );
        }
    }
}