<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Questionnaire;
use App\Models\Criterion;
use App\Models\Alternative;

class QuestionnaireAnswer extends Model
{
    use HasFactory;

    protected $table = 'questionnaires_answers';

    protected $fillable = ['questionnaire_id', 'criterion_id', 'alternative_id', 'score'];

    public function questionnaire()
    {
        return $this->belongsTo(Questionnaire::class);
    }

    public function criterion()
    {
        return $this->belongsTo(Criterion::class);
    }

    public function alternative()
    {
        return $this->belongsTo(Alternative::class);
    }
}
