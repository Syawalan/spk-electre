<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\QuestionnaireAnswer;
use App\Models\User;
use App\Models\ElectreResult;
use App\Models\Criterion;

class Questionnaire extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'purpose'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function answers()
    {
        return $this->hasMany(QuestionnaireAnswer::class);
    }

    public function result()
    {
        return $this->hasOne(ElectreResult::class);
    }

    public function criteria()
    {
        // Asumsi kolom kunci di tabel 'criteria' adalah 'questionnaire_id'
        return $this->hasMany(Criterion::class, 'questionnaire_id');
    }

    public function alternatives()
    {
        // Alternatif HARUS memiliki foreign key 'questionnaire_id'
        return $this->hasMany(Alternative::class, 'questionnaire_id');
    }
}
