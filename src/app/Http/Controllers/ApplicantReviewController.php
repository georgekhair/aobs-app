<?php

namespace App\Http\Controllers;

use \Mpdf\Mpdf;
use App\Models\Applicant;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Storage;


class ApplicantReviewController extends Controller
{
    public function create(Applicant $applicant)
    {
        $applicant->load(['documents', 'familyMembers', 'students', 'marriedMembers', 'assistanceRequest']);
        return Inertia::render('Applications/ReviewForm', [
            'applicant' => $applicant
        ]);
    }

    public function store(Request $request, Applicant $applicant)
    {
        $validated = $request->validate([
            'review_status' => ['required', Rule::in(['approved', 'rejected', 'pending'])],
            'review_notes' => ['nullable', 'string'],
            'review_to_pay_amount' => ['nullable', 'numeric', 'min:0'],
            'reviewer_signature' => ['nullable', 'string'], // base64 or path
            'session_number' => ['nullable', 'string', 'max:255'],
        ]);

        $applicant->review_status = $validated['review_status'];
        $applicant->review_notes = $validated['review_notes'] ?? null;
        $applicant->review_to_pay_amount = $validated['review_to_pay_amount'] ?? null;
        $applicant->reviewer_signature = $validated['reviewer_signature'] ?? null;
        $applicant->session_number = $validated['session_number'] ?? null;
        $applicant->reviewed_by = Auth::id();
        $applicant->save();

        return redirect()
            ->route('applications.show', $applicant->id)
            ->with('success', 'تمت مراجعة الطلب بنجاح.');
    }

    

public function exportReviewPdf(Applicant $applicant)
    {
        // Decode JSON fields
        $applicant->family_members = json_decode($applicant->family_members, true);
        $applicant->students = json_decode($applicant->students, true);
        $applicant->married_members = json_decode($applicant->married_members, true);
        $applicant->housing_info = json_decode($applicant->housing_info, true);
        $applicant->assistance_request = json_decode($applicant->assistance_request, true);
        $applicant->health_and_living = json_decode($applicant->health_and_living, true);
        $applicant->documents = json_decode($applicant->documents, true);

        $html = View::make('pdf.applicant-review', compact('applicant'))->render();

        $mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'default_font' => 'arial',
    'orientation' => 'P'
]);

        $mpdf->WriteHTML($html);
return response($mpdf->Output('', 'S'), 200)->withHeaders([
    'Content-Type' => 'application/pdf',
]);
    }
}