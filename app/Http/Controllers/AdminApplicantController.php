<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\JobVacancy;
use Illuminate\Http\Request;


class AdminApplicantController extends Controller
{


    /*
    |--------------------------------------------------------------------------
    | Display Applicant Dashboard
    |--------------------------------------------------------------------------
    */
public function ranking()
{
    $rankings = \App\Models\InterviewEvaluation::with([
        'applicant.jobVacancy'
    ])
    ->orderBy('total_score', 'desc')
    ->get();


    return view(
        'applicants.ranking',
        compact('rankings')
    );
}
    public function index(Request $request)
    {


        $query = Applicant::with('jobVacancy');



        // Search applicant by name, phone, email

        if ($request->filled('search')) {


            $search = $request->search;


            $query->where(function($q) use ($search){


                $q->where('full_name','like','%'.$search.'%')

                  ->orWhere('phone','like','%'.$search.'%')

                  ->orWhere('email','like','%'.$search.'%');


            });


        }



        // Filter by status

        if ($request->filled('status')) {


            $query->where(
                'status',
                $request->status
            );


        }



        // Filter by vacancy

        if ($request->filled('vacancy')) {


            $query->where(
                'job_vacancy_id',
                $request->vacancy
            );


        }



        $applicants = $query
            ->latest()
            ->get();



        $vacancies = JobVacancy::latest()->get();



        // Dashboard statistics

        $totalApplicants = Applicant::count();


        $pending = Applicant::where(
            'status',
            'Pending'
        )->count();



        $shortlisted = Applicant::where(
            'status',
            'Shortlisted'
        )->count();



        $interview = Applicant::where(
            'status',
            'Interview'
        )->count();



        $selected = Applicant::where(
            'status',
            'Selected'
        )->count();



        $rejected = Applicant::where(
            'status',
            'Rejected'
        )->count();



        return view(
            'admin.applicants.index',
            compact(
                'applicants',
                'vacancies',
                'totalApplicants',
                'pending',
                'shortlisted',
                'interview',
                'selected',
                'rejected'
            )
        );


    }





    /*
    |--------------------------------------------------------------------------
    | View Applicant Details
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {


        $applicant = Applicant::with('jobVacancy')
            ->findOrFail($id);



        return view(
            'admin.applicants.show',
            compact('applicant')
        );


    }





    /*
    |--------------------------------------------------------------------------
    | Update Applicant Status
    |--------------------------------------------------------------------------
    */

    public function updateStatus(Request $request, $id)
    {


        $request->validate([


            'status' => 'required|in:Pending,Shortlisted,Interview,Selected,Rejected'


        ]);



        $applicant = Applicant::findOrFail($id);



        $applicant->status = $request->status;



        $applicant->save();



        return redirect()
            ->back()
            ->with(
                'success',
                'Applicant status updated successfully.'
            );


    }


}