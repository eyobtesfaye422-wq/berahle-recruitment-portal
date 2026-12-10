<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use Barryvdh\DomPDF\Facade\Pdf;

class AppointmentLetterController extends Controller
{
    public function generate(Applicant $applicant)
    {
        $applicant->load('vacancy');

        $pdf = Pdf::loadView(
            'admin.appointment_letter',
            compact('applicant')
        );

        return $pdf->download(
            'Appointment_Letter_'.$applicant->id.'.pdf'
        );
    }
}