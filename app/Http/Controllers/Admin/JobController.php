<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AtsJob;

class JobController extends Controller
{
    public function index()
    {
        $jobs = AtsJob::latest()->paginate(10);
        return view('admin.jobs.index', compact('jobs'));
    }

    public function create()
    {
        return view('admin.jobs.create');
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'title' => 'required|string|max:255',
            'position_type' => 'required|in:full-time,part-time',
            'location' => 'required|string|max:255',
            'description' => 'required|string',
            'is_fresher' => 'required|boolean',
            'experience_start' => 'nullable|date_format:Y|required_if:is_fresher,0',
            'experience_end' => 'nullable|date_format:Y|required_if:is_fresher,0|after_or_equal:experience_start',
            'status' => 'required|in:active,inactive',
            'preferred_skills' => 'nullable|array',
            'preferred_skills.*' => 'string|max:255'
        ]);

        // Save job with preferred_skills
        AtsJob::create([
            'title' => $request->title,
            'position_type' => $request->position_type,
            'location' => $request->location,
            'description' => $request->description,
            'is_fresher' => $request->is_fresher,
            'experience_start' => $request->experience_start,
            'experience_end' => $request->experience_end,
            'status' => $request->status,
            'preferred_skills' => $request->preferred_skills // automatically cast to JSON if model has cast
        ]);

        return redirect()->route('jobs.index')->with('success', 'Job created successfully.');
    }

    public function show(AtsJob $job)
    {
        return view('admin.jobs.show', compact('job'));
    }

    public function edit(AtsJob $job)
    {
        return view('admin.jobs.edit', compact('job'));
    }

    public function update(Request $request, AtsJob $job)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'position_type' => 'required|in:full-time,part-time',
            'location' => 'required|string|max:255',
            'description' => 'required|string',
            'is_fresher' => 'required|boolean',
            'experience_start' => 'nullable|date_format:Y|required_if:is_fresher,0',
            'experience_end' => 'nullable|date_format:Y|required_if:is_fresher,0|after_or_equal:experience_start',
            'status' => 'required|in:active,inactive',
            'preferred_skills' => 'nullable|array',
            'preferred_skills.*' => 'string|max:255'
        ]);

        $job->update([
            'title' => $request->title,
            'position_type' => $request->position_type,
            'location' => $request->location,
            'description' => $request->description,
            'is_fresher' => $request->is_fresher,
            'experience_start' => $request->experience_start,
            'experience_end' => $request->experience_end,
            'status' => $request->status,
            'preferred_skills' => $request->preferred_skills
        ]);

        return redirect()->route('jobs.index')->with('success', 'Job updated successfully.');
    }

    public function destroy(AtsJob $job)
    {
        $job->delete();
        return redirect()->route('jobs.index')->with('success', 'Job deleted successfully.');
    }
}
