<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeadController extends Controller
{
    /**
     * Requirement: Normal users should only be able to access their own assigned data.
     * Administrators can see all leads.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return response()->json(Lead::all());
        }

        return response()->json(Lead::where('assigned_user_id', $user->id)->get());
    }

    /**
     * Requirement: Administrator can create leads.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_info' => 'required|string',
            'description' => 'required|string',
        ]);

        $lead = Lead::create($validated);

        return response()->json([
            'message' => 'Lead created successfully',
            'lead' => $lead
        ], 201);
    }

    /**
     * Requirement: System should support auto-generation of sample leads.
     * This endpoint triggers the factory we built earlier.
     */
    public function seed()
    {
        Lead::factory()->count(10)->create();

        return response()->json(['message' => '10 sample leads generated successfully']);
    }

    public function dashboard()
    {
        $user = auth()->user();

        // Administrator sees all leads [cite: 21, 33]
        if ($user->role === 'admin') {
            $leads = \App\Models\Lead::all();
        } else {
            // Normal users only see their assigned data [cite: 20, 24]
            $leads = \App\Models\Lead::where('assigned_user_id', $user->id)->get();
        }

        return view('dashboard', compact('leads'));
    }
}