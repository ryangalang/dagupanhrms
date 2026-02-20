<?php
// app/Http/Controllers/ApplicationController.php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Position;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    // ── 1. Position Listing ────────────────────────────────────────────
    public function index()
    {
        $openPositions = Position::where('is_open', true)
            ->where('date_expiration', '>=', now())
            ->orderBy('place_of_assignment')
            ->orderBy('salary_grade', 'desc')
            ->get();

        $closedPositions = Position::where(function ($q) {
            $q->where('is_open', false)
              ->orWhere('date_expiration', '<', now());
        })->orderBy('position_title')->get();

        return view('applicant.index', compact('openPositions', 'closedPositions'));
    }

    // ── 2. Application Form ────────────────────────────────────────────
    public function apply(Position $position)
    {
        if (! $position->is_accepting) {
            return redirect()->route('apply.index')
                ->with('error', 'This position is no longer accepting applications.');
        }
        return view('applicant.apply', compact('position'));
    }

    // ── 3. Store Application ───────────────────────────────────────────
    public function store(Request $request, Position $position)
    {
        if (! $position->is_accepting) {
            return redirect()->route('apply.index')
                ->with('error', 'This position is no longer accepting applications.');
        }

        $validated = $request->validate([
            // Personal
            'family_name'               => ['required', 'string', 'max:100'],
            'given_name'                => ['required', 'string', 'max:100'],
            'middle_name'               => ['nullable', 'string', 'max:100'],
            'name_extension'            => ['nullable', 'string', 'max:10'],
            'birthdate'                 => ['required', 'date', 'before:today'],
            'sex'                       => ['required', 'in:Male,Female,Prefer not to say'],
            'barangay'                  => ['required', 'string', 'max:200'],
            'city_municipality'         => ['required', 'string', 'max:100'],
            'province'                  => ['nullable', 'string', 'max:100'],
            'email'                     => ['required', 'email', 'max:200'],
            'cellphone'                 => ['required', 'string', 'max:20'],
            // Education
            'txt_education'             => ['required', 'string', 'max:500'],
            'code_education'            => ['required', 'string', 'max:100'],
            'code_education_value'      => ['required', 'numeric', 'min:0', 'max:6'],
            'code_education_units'      => ['nullable', 'integer', 'min:0', 'max:200'],
            'code_education_relevant'   => ['nullable'],
            'school_name'               => ['nullable', 'string', 'max:200'],
            'graduation_year'           => ['nullable', 'integer', 'min:1970', 'max:' . now()->year],
            // Training
            'txt_training'              => ['nullable', 'string', 'max:2000'],
            'code_training_hours'       => ['required', 'numeric', 'min:0'],
            'code_training_rate'        => ['required', 'numeric'],
            // Experience
            'txt_experience'            => ['nullable', 'string', 'max:2000'],
            'code_experience_years'     => ['required', 'numeric', 'min:0'],
            'code_experience_rate'      => ['required', 'numeric'],
            'last_position'             => ['nullable', 'string', 'max:200'],
            'last_employer'             => ['nullable', 'string', 'max:200'],
            // Eligibility
            'txt_eligibility'           => ['nullable', 'string', 'max:300'],
            'code_eligibility_value'    => ['required', 'numeric', 'min:0'],
            'code_eligibility_relevant' => ['nullable'],
            'eligibility_rating'        => ['nullable', 'string', 'max:20'],
            'eligibility_date'          => ['nullable', 'date'],
            // Declaration
            'declaration'               => ['required', 'accepted'],
        ], [
            'declaration.accepted' => 'You must agree to the declaration before submitting.',
        ]);

        $scores = Application::computeScores($validated);

        $application = Application::create(array_merge($validated, $scores, [
            'reference_code'             => Application::generateRefCode(),
            'position_id'                => $position->id,
            'code_education_units'       => $validated['code_education_units'] ?? 0,
            'code_education_relevant'    => $request->boolean('code_education_relevant', true),
            'code_eligibility_relevant'  => $request->boolean('code_eligibility_relevant', true),
        ]));

        return redirect()->route('apply.confirmation', $application);
    }

    // ── 4. Confirmation Page ───────────────────────────────────────────
    public function confirmation(Application $application)
    {
        $application->load('position');
        return view('applicant.confirmation', compact('application'));
    }
}