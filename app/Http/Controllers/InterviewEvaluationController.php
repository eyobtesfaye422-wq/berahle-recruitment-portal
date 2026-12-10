<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InterviewEvaluation;
use App\Models\Applicant;


class InterviewEvaluationController extends Controller
{


    public function create($applicant_id)
    {

        $applicant = Applicant::findOrFail($applicant_id);


        return view(
            'admin.interview.create',
            compact('applicant')
        );

    }



    public function store(Request $request)
    {


        $request->validate([

            'applicant_id'=>'required|exists:applicants,id',

            'technical_score'=>'required|integer|min:0|max:25',

            'experience_score'=>'required|integer|min:0|max:25',

            'communication_score'=>'required|integer|min:0|max:25',

            'professionalism_score'=>'required|integer|min:0|max:25',

        ]);



        $total_score =
            $request->technical_score +
            $request->experience_score +
            $request->communication_score +
            $request->professionalism_score;



        InterviewEvaluation::create([

            'applicant_id'=>$request->applicant_id,

            'technical_score'=>$request->technical_score,

            'experience_score'=>$request->experience_score,

            'communication_score'=>$request->communication_score,

            'professionalism_score'=>$request->professionalism_score,

            'total_score'=>$total_score,

        ]);



        return redirect()
            ->route('ranking')
            ->with(
                'success',
                'Interview evaluation saved successfully.'
            );

    }





    public function ranking()

{

    $rankings = InterviewEvaluation::with([
        'applicant.vacancy'
    ])
    ->orderBy('total_score','desc')
    ->get();


    foreach($rankings as $index => $ranking)
    {

        if($index == 0)
        {
            $ranking->selection_status = "Selected";
        }

        elseif($index == 1)
        {
            $ranking->selection_status = "Waiting List";
        }

        else
        {
            $ranking->selection_status = "Not Selected";
        }

    }


    return view(
        'admin.ranking',
        compact('rankings')
    );

}





    public function show($id)
    {

        $evaluation = InterviewEvaluation::with('applicant')
            ->findOrFail($id);


        return view(
            'admin.interview.show',
            compact('evaluation')
        );

    }




    public function destroy($id)
    {

        $evaluation = InterviewEvaluation::findOrFail($id);


        $evaluation->delete();



        return redirect()
            ->route('ranking')
            ->with(
                'success',
                'Evaluation deleted successfully.'
            );

    }


}