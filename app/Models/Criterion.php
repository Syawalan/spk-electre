<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\QuestionnaireAnswer;
use App\Models\User;

class Criterion extends Model
{
    use HasFactory;

    protected $fillable = [
        'questionnaire_id', // Kunci asing yang menghubungkan ke kuesioner
        'name',
        'weight',
        'type', // benefit atau cost
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function answers()
    {
        return $this->hasMany(QuestionnaireAnswer::class);
    }

    public function questionnaire()
    {
        return $this->belongsTo(Questionnaire::class);
    }

}
