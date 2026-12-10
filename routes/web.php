<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FinalApprovalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JobVacancyController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\AdminApplicantController;
use App\Http\Controllers\InterviewEvaluationController;
use App\Http\Controllers\AppointmentLetterController;

Route::get(
    '/admin/appointment-letter/{applicant}',
    [AppointmentLetterController::class, 'generate']
)->middleware(['auth'])->name('appointment.letter');
Route::get(
    '/admin/applicant/{id}/approve',
    [FinalApprovalController::class,'approve']
)
->name('applicant.approve');


Route::get(
    '/admin/applicant/{id}/reject',
    [FinalApprovalController::class,'reject']
)
->name('applicant.reject');


Route::get(
    '/admin/applicant/{id}/waiting',
    [FinalApprovalController::class,'waiting']
)
->name('applicant.waiting');

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    return view('welcome');

});



/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    return view('dashboard');

})
->middleware(['auth', 'verified'])
->name('dashboard');




/*
|--------------------------------------------------------------------------
| User Profile Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {


    Route::get(
        '/profile',
        [ProfileController::class, 'edit']
    )
    ->name('profile.edit');



    Route::patch(
        '/profile',
        [ProfileController::class, 'update']
    )
    ->name('profile.update');



    Route::delete(
        '/profile',
        [ProfileController::class, 'destroy']
    )
    ->name('profile.destroy');


});




/*
|--------------------------------------------------------------------------
| HR Admin Recruitment Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','admin'])->group(function () { Route::get(
    '/admin/ranking',
    [AdminApplicantController::class,'ranking']
)
->name('admin.ranking');


    /*
    |--------------------------------------------------------------------------
    | HR Applicant Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/applicants',
        [AdminApplicantController::class,'index']
    )
    ->name('admin.applicants');



    /*
    |--------------------------------------------------------------------------
    | View Applicant Details
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/admin/applicants/{id}',
        [AdminApplicantController::class,'show']
    )
    ->name('admin.applicants.show');



    /*
    |--------------------------------------------------------------------------
    | Update Applicant Status
    |--------------------------------------------------------------------------
    */

    Route::patch(
        '/admin/applicants/{id}',
        [AdminApplicantController::class,'updateStatus']
    )
    ->name('admin.applicants.status');



    /*
    |--------------------------------------------------------------------------
    | Save Interview Score
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/admin/interview-score',
        [InterviewEvaluationController::class,'store']
    )
    ->name('admin.interview.score');


});




/*
|--------------------------------------------------------------------------
| Vacancy Management
|--------------------------------------------------------------------------
*/

Route::resource(
    'job-vacancies',
    JobVacancyController::class
);




/*
|--------------------------------------------------------------------------
| Applicant Application
|--------------------------------------------------------------------------
*/

Route::get(
    '/apply/{id}',
    [ApplicantController::class,'create']
)
->name('apply');



Route::post(
    '/apply',
    [ApplicantController::class,'store']
)
->name('apply.store');




/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
Route::get('/admin/ranking', 
    [InterviewEvaluationController::class, 'ranking']
)->middleware(['auth'])->name('ranking');