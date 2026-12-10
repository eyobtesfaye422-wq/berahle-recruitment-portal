<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{

    protected $fillable = [

        'job_vacancy_id',
        'full_name',
        'phone',
        'email',
        'education',
        'experience',
        'cv',
        'status',

    ];


    public function vacancy()
    {
        return $this->belongsTo(JobVacancy::class, 'job_vacancy_id');
    }


    public function interviewEvaluation()
    {
        return $this->hasOne(InterviewEvaluation::class);
    }

}