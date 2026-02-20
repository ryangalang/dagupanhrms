<?php
// app/Http/Controllers/Admin/ApplicationController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Position;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    // ── List / Search ──────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Application::with('position')->latest();

        if ($s = $request->search) {
            $query->where(function ($q) use ($s) {
                $q->where('family_name',    'like', "%{$s}%")
                  ->orWhere('given_name',   'like', "%{$s}%")
                  ->orWhere('reference_code','like', "%{$s}%")
                  ->orWhere('email',        'like', "%{$s}%");
            });
        }

        if ($request->position_id) {
            $query->where('position_id', $request->position_id);
        }

        if ($request->qs === 'pass') {
            $query->where('met_qs', true);
        } elseif ($request->qs === 'fail') {
            $query->where('met_qs', false);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $applications = $query->paginate(20)->withQueryString();
        $positions    = Position::orderBy('position_title')->get();

        return view('admin.applications.index', compact('applications', 'positions'));
    }

    // ── Show Detail ────────────────────────────────────────────────────
    public function show(Application $application)
    {
        $application->load('position');

        $rank = Application::where('position_id', $application->position_id)
            ->where('score_total', '>', $application->score_total)
            ->count() + 1;

        $total = Application::where('position_id', $application->position_id)->count();

        return view('admin.applications.show',
            compact('application', 'rank', 'total'));
    }

    // ── Update Status ──────────────────────────────────────────────────
    public function updateStatus(Request $request, Application $application)
    {
        $request->validate([
            'status'        => ['required', 'in:submitted,under_review,shortlisted,rejected,hired'],
            'admin_remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $application->update([
            'status'        => $request->status,
            'admin_remarks' => $request->admin_remarks,
        ]);

        return back()->with('success', 'Status updated successfully.');
    }

    // ── Delete ─────────────────────────────────────────────────────────
    public function destroy(Application $application)
    {
        $application->delete();
        return redirect()->route('admin.applications.index')
            ->with('success', 'Application record deleted.');
    }

    // ── Rankings ───────────────────────────────────────────────────────
    public function rankings(Request $request)
    {
        $positions        = Position::withCount('applications')
            ->having('applications_count', '>', 0)->get();
        $positionId       = $request->position_id;
        $selectedPosition = null;
        $ranked           = collect();

        if ($positionId) {
            $selectedPosition = Position::findOrFail($positionId);
            $ranked = Application::where('position_id', $positionId)
                ->orderByDesc('score_total')
                ->get();
        }

        return view('admin.applications.rankings',
            compact('positions', 'ranked', 'selectedPosition', 'positionId'));
    }

    // ── CSV Export ─────────────────────────────────────────────────────
    public function export(Request $request)
    {
        $query = Application::with('position')->latest();
        if ($request->position_id) {
            $query->where('position_id', $request->position_id);
        }
        $apps = $query->orderByDesc('score_total')->get();

        $filename = 'dagupan_applications_' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $cols = [
            'Ref No.','Position Code','Position Title','Office',
            'Family Name','Given Name','Middle Name','Birthdate','Sex',
            'Address','Email','Cellphone',
            'Education','School','Training Hours','Exp Years','Eligibility',
            'Educ Score','Training Score','Exp Score','Elig Score','Total Score',
            'Met QS','Status','Submitted',
        ];

        $cb = function () use ($apps, $cols) {
            $f = fopen('php://output', 'w');
            fputcsv($f, $cols);
            foreach ($apps as $a) {
                fputcsv($f, [
                    $a->reference_code,
                    $a->position->code_pub ?? '',
                    $a->position->position_title ?? '',
                    $a->position->place_of_assignment ?? '',
                    $a->family_name, $a->given_name, $a->middle_name ?? '',
                    $a->birthdate?->format('Y-m-d') ?? '', $a->sex,
                    "{$a->barangay}, {$a->city_municipality}", $a->email, $a->cellphone,
                    $a->code_education, $a->school_name ?? '',
                    $a->code_training_hours, $a->code_experience_years, $a->txt_eligibility ?? '',
                    number_format($a->score_education, 4),
                    number_format($a->score_training, 4),
                    number_format($a->score_experience, 4),
                    number_format($a->score_eligibility, 4),
                    number_format($a->score_total, 4),
                    $a->met_qs ? 'Yes' : 'No',
                    $a->status_label,
                    $a->created_at->format('Y-m-d H:i'),
                ]);
            }
            fclose($f);
        };

        return response()->stream($cb, 200, $headers);
    }
}