<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Applicant;


class FinalApprovalController extends Controller
{


    /**
     * Approve applicant
     */
    public function approve($id)
    {

        $applicant = Applicant::findOrFail($id);


        $applicant->update([

            'final_status' => 'Selected'

        ]);


        return redirect()
            ->route('ranking')
            ->with(
                'success',
                'Applicant approved successfully.'
            );

    }



    /**
     * Reject applicant
     */
    public function reject($id)
    {

        $applicant = Applicant::findOrFail($id);


        $applicant->update([

            'final_status' => 'Not Selected'

        ]);


        return redirect()
            ->route('ranking')
            ->with(
                'success',
                'Applicant rejected successfully.'
            );

    }



    /**
     * Waiting list
     */
    public function waiting($id)
    {

        $applicant = Applicant::findOrFail($id);


        $applicant->update([

            'final_status' => 'Waiting List'

        ]);


        return redirect()
            ->route('ranking')
            ->with(
                'success',
                'Applicant moved to waiting list.'
            );

    }


}