<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobVacancy extends Model
{

    protected $fillable = [

        'title',
        'department',
        'description',
        'qualification',
        'experience',
        'deadline',
        'status',

    ];


    public function applicants()
    {
        return $this->hasMany(Applicant::class, 'job_vacancy_id');
    }

}