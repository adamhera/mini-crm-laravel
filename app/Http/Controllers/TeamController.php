<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    /**
     * Requirement: Create team [cite: 38]
     * Only accessible by Administrator [cite: 23]
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:teams,name',
        ]);

        $team = Team::create($validated);

        return response()->json($team, 201);
    }

    /**
     * Requirement: View team members [cite: 40]
     */
    public function show(Team $team)
    {
        // Load the users associated with this team
        return response()->json($team->load('users'));
    }
}
