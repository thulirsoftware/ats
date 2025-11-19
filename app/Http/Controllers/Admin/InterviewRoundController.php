<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AtsInterviewRound;
use Illuminate\Http\Request;

class InterviewRoundController extends Controller
{
    /**
     * Display a listing of the interview rounds.
     */
    public function index()
    {
        $rounds = AtsInterviewRound::orderBy('display_order')->get();
        return view('admin.interview_rounds.index', compact('rounds'));
    }

    /**
     * Show the form for creating a new interview round.
     */
    public function create()
    {
        return view('admin.interview_rounds.create');
    }

    /**
     * Store a newly created interview round in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'display_order' => 'required|integer|min:1'
        ]);

        AtsInterviewRound::create($request->only(['name', 'description', 'display_order']));

        return redirect()->route('interview_rounds.index')->with('success', 'Interview round added successfully.');
    }

    /**
     * Show the form for editing the specified interview round.
     */
    public function edit(AtsInterviewRound $interviewRound)
    {
        return view('admin.interview_rounds.edit', compact('interviewRound'));
    }

    /**
     * Update the specified interview round in storage.
     */
    public function update(Request $request, AtsInterviewRound $interviewRound)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'display_order' => 'required|integer|min:1'
        ]);

        $interviewRound->update($request->only(['name', 'description', 'display_order']));

        return redirect()->route('interview_rounds.index')->with('success', 'Interview round updated successfully.');
    }

    /**
     * Remove the specified interview round from storage.
     */
    public function destroy(AtsInterviewRound $interviewRound)
    {
        $interviewRound->delete();

        return redirect()->route('interview_rounds.index')->with('success', 'Interview round deleted successfully.');
    }
}
