<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    /**
     * Requirement: Assign a lead to a specific user [cite: 42]
     */
    public function assignSingle(Request $request, Lead $lead)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $lead->update(['assigned_user_id' => $validated['user_id']]);

        return response()->json(['message' => 'Lead assigned successfully', 'lead' => $lead]);
    }

    /**
     * Requirement: Bulk assignment with Round-Robin distribution [cite: 43, 44]
     */
    public function bulkAssign(Request $request)
    {
        $validated = $request->validate([
            'team_id' => 'required|exists:teams,id',
            'lead_ids' => 'required|array',
            'lead_ids.*' => 'exists:leads,id',
        ]);

        $team = Team::find($validated['team_id']);
        $members = $team->users; // Get all team members [cite: 40]

        if ($members->isEmpty()) {
            return response()->json(['message' => 'Team has no members'], 400);
        }

        $leads = Lead::whereIn('id', $validated['lead_ids'])->get();
        $memberCount = $members->count();

        foreach ($leads as $index => $lead) {
            // Round-robin logic: using the modulo operator to cycle through members 
            $assignedUser = $members[$index % $memberCount];
            $lead->update(['assigned_user_id' => $assignedUser->id]);
        }

        return response()->json(['message' => 'Leads distributed via Round-Robin successfully']);
    }
}
