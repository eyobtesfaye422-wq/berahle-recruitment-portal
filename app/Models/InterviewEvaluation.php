<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InterviewEvaluation extends Model
{

    protected $fillable = [

        'applicant_id',
        'technical_score',
        'experience_score',
        'communication_score',
        'professionalism_score',
        'total_score',

    ];


    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

}