<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobVacancy;

class JobVacancyController extends Controller
{

public function index()
{
    $vacancies = JobVacancy::all();

    return view('job-vacancies.index',
    compact('vacancies'));
}


public function create()
{
    return view('job-vacancies.create');
}


public function store(Request $request)
{

$request->validate([
'title'=>'required',
'deadline'=>'required'
]);


JobVacancy::create($request->all());


return redirect()
->route('job-vacancies.create')
->with('success','Vacancy saved successfully');

}


}