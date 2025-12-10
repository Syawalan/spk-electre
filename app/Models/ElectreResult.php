<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Questionnaire;

class ElectreResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'questionnaire_id',
        'concordance_matrix',
        'discordance_matrix',
        'outranking_matrix',
        'final_ranking'
    ];

    protected $casts = [
        'concordance_matrix' => 'array',
        'discordance_matrix' => 'array',
        'outranking_matrix' => 'array',
        'final_ranking' => 'array', // Baris inilah yang mencegah error di view
    ];

    public function questionnaire()
    {
        return $this->belongsTo(Questionnaire::class);
    }
}
