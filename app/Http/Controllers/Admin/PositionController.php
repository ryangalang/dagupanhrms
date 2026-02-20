<?php
// app/Http/Controllers/Admin/PositionController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    // ── List All Positions ─────────────────────────────────────────────
    public function index()
    {
        $positions = Position::withCount('applications')
            ->orderBy('place_of_assignment')
            ->orderBy('position_title')
            ->get();

        return view('admin.positions.index', compact('positions'));
    }

    // ── Edit Form ──────────────────────────────────────────────────────
    public function edit(Position $position)
    {
        return view('admin.positions.edit', compact('position'));
    }

    // ── Update Dates / Toggle ──────────────────────────────────────────
    public function update(Request $request, Position $position)
    {
        $request->validate([
            'is_open'         => ['nullable', 'boolean'],
            'date_open'       => ['nullable', 'date'],
            'date_expiration' => ['required', 'date'],
        ]);

        $position->update([
            'is_open'         => $request->boolean('is_open'),
            'date_open'       => $request->date_open ?: null,
            'date_expiration' => $request->date_expiration,
        ]);

        return redirect()->route('admin.positions.index')
            ->with('success', "Position \"{$position->position_title}\" updated successfully.");
    }

    // ── Quick Toggle (Open ↔ Close) ────────────────────────────────────
    public function toggle(Position $position)
    {
        $position->update(['is_open' => ! $position->is_open]);

        $label = $position->is_open ? 'opened' : 'closed';

        return back()->with('success', "Position \"{$position->position_title}\" has been {$label}.");
    }
}