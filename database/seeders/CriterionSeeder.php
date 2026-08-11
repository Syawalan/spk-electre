<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Criterion;
use App\Models\Questionnaire;
use App\Models\User;

class CriterionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();
        $questionnaire = Questionnaire::firstOrCreate(
            ['id' => 1],
            [
                'user_id' => $admin->id,
                'purpose' => 'Penilaian dan Pemilihan Vendor Web Developer Terbaik',
            ]
        );

        $criteria = [
            [
                'name' => 'Kualitas Pengalaman / Keahlian',
                'weight' => 5,
                'type' => 'benefit',
                'questionnaire_id' => $questionnaire->id,
                'created_by' => $admin->id,
            ],
            [
                'name' => 'Kesesuaian Anggaran / Biaya',
                'weight' => 4,
                'type' => 'cost',
                'questionnaire_id' => $questionnaire->id,
                'created_by' => $admin->id,
            ],
            [
                'name' => 'Ketepatan Waktu Pengerjaan',
                'weight' => 4,
                'type' => 'benefit',
                'questionnaire_id' => $questionnaire->id,
                'created_by' => $admin->id,
            ],
            [
                'name' => 'Kualitas Komunikasi & Respons',
                'weight' => 3,
                'type' => 'benefit',
                'questionnaire_id' => $questionnaire->id,
                'created_by' => $admin->id,
            ],
            [
                'name' => 'Portofolio & Rekam Jejak Kerja',
                'weight' => 3,
                'type' => 'benefit',
                'questionnaire_id' => $questionnaire->id,
                'created_by' => $admin->id,
            ],
        ];

        foreach ($criteria as $item) {
            Criterion::updateOrCreate(
                [
                    'name' => $item['name'],
                    'questionnaire_id' => $item['questionnaire_id'],
                ],
                $item
            );
        }
    }
}