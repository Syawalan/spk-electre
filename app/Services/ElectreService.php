<?php

namespace App\Services;

use App\Models\Questionnaire;
use App\Models\QuestionnaireAnswer;
use App\Models\ElectreResult;

class ElectreService
{
    /**
     * Jalankan perhitungan ELECTRE untuk satu kuesioner
     */
    public function calculate(Questionnaire $questionnaire)
    {
        // 1. Ambil data input (answers)
        $answers = QuestionnaireAnswer::where('questionnaire_id', $questionnaire->id)
            ->with(['criterion', 'alternative'])
            ->get();

        // Susun matriks keputusan: [alternatif][kriteria] = score
        $matrix = [];
        $criteria = [];
        $alternatives = [];

        foreach ($answers as $ans) {
            $criteria[$ans->criterion_id] = $ans->criterion->weight;
            $alternatives[$ans->alternative_id] = $ans->alternative->name;
            $matrix[$ans->alternative_id][$ans->criterion_id] = $ans->score;
        }

        // 2. Normalisasi matriks
        $normalized = $this->normalize($matrix);

        // 3. Matriks terbobot
        $weighted = $this->applyWeights($normalized, $criteria);

        // 4. Matriks concordance & discordance
        $concordance = $this->calculateConcordance($weighted, $criteria);
        $discordance = $this->calculateDiscordance($weighted);

        // 5. Outranking relation
        $outranking = $this->calculateOutranking($concordance, $discordance);

        // 6. Final ranking (sederhana: hitung jumlah outranking)
        $ranking = $this->calculateRanking($outranking, $alternatives);

        // 7. Simpan hasil ke database
        $result = ElectreResult::create([
            'questionnaire_id' => $questionnaire->id,
            'concordance_matrix' => $concordance,
            'discordance_matrix' => $discordance,
            'outranking_matrix' => $outranking,
            'final_ranking' => $ranking,
        ]);

        return $result;
    }

    private function normalize($matrix)
    {
        // Normalisasi berdasarkan akar jumlah kuadrat tiap kriteria
        $normalized = [];
        $denominator = [];

        // hitung denominator per kriteria
        foreach ($matrix as $altId => $criteriaScores) {
            foreach ($criteriaScores as $critId => $score) {
                $denominator[$critId] = ($denominator[$critId] ?? 0) + pow($score, 2);
            }
        }
        foreach ($denominator as $critId => $sum) {
            $denominator[$critId] = sqrt($sum);
        }

        // normalisasi
        foreach ($matrix as $altId => $criteriaScores) {
            foreach ($criteriaScores as $critId => $score) {
                $normalized[$altId][$critId] = $score / $denominator[$critId];
            }
        }

        return $normalized;
    }

    private function applyWeights($normalized, $criteria)
    {
        $weighted = [];
        foreach ($normalized as $altId => $criteriaScores) {
            foreach ($criteriaScores as $critId => $score) {
                $weighted[$altId][$critId] = $score * $criteria[$critId];
            }
        }
        return $weighted;
    }

    private function calculateConcordance($weighted, $criteria)
    {
        // Concordance index: sum bobot kriteria di mana alternatif i >= j
        $concordance = [];
        $altIds = array_keys($weighted);

        foreach ($altIds as $i) {
            foreach ($altIds as $j) {
                if ($i == $j) continue;
                $sum = 0;
                foreach ($criteria as $critId => $weight) {
                    if ($weighted[$i][$critId] >= $weighted[$j][$critId]) {
                        $sum += $weight;
                    }
                }
                $concordance[$i][$j] = $sum;
            }
        }
        return $concordance;
    }

    private function calculateDiscordance($weighted)
    {
        // Discordance index: max selisih / max selisih keseluruhan
        $discordance = [];
        $altIds = array_keys($weighted);

        foreach ($altIds as $i) {
            foreach ($altIds as $j) {
                if ($i == $j) continue;
                $numerator = 0;
                $denominator = 0;
                foreach ($weighted[$i] as $critId => $score) {
                    $diff = abs($score - $weighted[$j][$critId]);
                    $denominator = max($denominator, $diff);
                    if ($score < $weighted[$j][$critId]) {
                        $numerator = max($numerator, $diff);
                    }
                }
                $discordance[$i][$j] = $denominator > 0 ? $numerator / $denominator : 0;
            }
        }
        return $discordance;
    }

    private function calculateOutranking($concordance, $discordance)
    {
        // Threshold sederhana: rata-rata nilai
        $cThreshold = $this->averageMatrix($concordance);
        $dThreshold = $this->averageMatrix($discordance);

        $outranking = [];
        foreach ($concordance as $i => $row) {
            foreach ($row as $j => $cVal) {
                $dVal = $discordance[$i][$j];
                $outranking[$i][$j] = ($cVal >= $cThreshold && $dVal <= $dThreshold) ? 1 : 0;
            }
        }
        return $outranking;
    }

    private function calculateRanking($outranking, $alternatives)
    {
        $scores = [];
        foreach ($outranking as $i => $row) {
            $scores[$i] = array_sum($row);
        }
        arsort($scores);
        $ranking = [];
        foreach ($scores as $altId => $score) {
            $ranking[] = $alternatives[$altId];
        }
        return $ranking;
    }

    private function averageMatrix($matrix)
    {
        $sum = 0; $count = 0;
        foreach ($matrix as $row) {
            foreach ($row as $val) {
                $sum += $val;
                $count++;
            }
        }
        return $count > 0 ? $sum / $count : 0;
    }
}