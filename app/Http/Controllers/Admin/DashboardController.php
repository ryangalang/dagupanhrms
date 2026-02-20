<?php
// app/Http/Controllers/Admin/DashboardController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Position;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total'        => Application::count(),
            'met_qs'       => Application::where('met_qs', true)->count(),
            'open_positions' => Position::where('is_open', true)
                                 ->where('date_expiration', '>=', now())->count(),
            'today'        => Application::whereDate('created_at', today())->count(),
        ];

        $recent = Application::with('position')
            ->latest()->limit(10)->get();

        $positionSummary = Position::withCount([
            'applications',
            'applications as met_qs_count' => fn($q) => $q->where('met_qs', true),
        ])
        ->having('applications_count', '>', 0)
        ->orderByDesc('applications_count')
        ->get();

        $allPositions = Position::orderBy('place_of_assignment')
            ->orderBy('salary_grade', 'desc')->get();

        return view('admin.dashboard',
            compact('stats', 'recent', 'positionSummary', 'allPositions'));
    }
}