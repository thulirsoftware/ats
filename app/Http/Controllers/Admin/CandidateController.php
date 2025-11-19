<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AtsCandidateRemark;
use App\Models\AtsInterviewRound;
use App\Models\CandidateDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\CandidateMessageMail;


class CandidateController extends Controller
{
    public function index(Request $request)
    {
        $query = CandidateDetail::with(['job', 'currentRound']); // Eager-load job relationship

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('email', 'like', '%' . $request->search . '%')
                ->orWhere('phone', 'like', '%' . $request->search . '%');
        }

        $candidates = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.candidates.index', compact('candidates'));
    }


    public function show($id)
    {
        $candidate = CandidateDetail::with(['job', 'remarks.interviewRound'])->findOrFail($id);



        $rounds = AtsInterviewRound::orderBy('display_order')->get();


        return view('admin.candidates.show', compact('candidate', 'rounds'));
    }


    public function sendMail(Request $request, $id)
    {
        $candidate = CandidateDetail::findOrFail($id);

        // Validate input
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Send email
        Mail::to($candidate->email)->send(new CandidateMessageMail($candidate, $request->subject, $request->message));

        return redirect()->back()->with('success', 'Email sent successfully to ' . $candidate->email);
    }
    public function storeRemark(Request $request, $id)
    {

        $request->validate([
            'round_id' => 'required|exists:ats_interview_rounds,id',
            'interviewer_name' => 'nullable|string|max:255',
            'remarks' => 'nullable|string',
        ]);

        $candidate = CandidateDetail::findOrFail($id);

        // Save the remark
        $remark = $candidate->remarks()->create([
            'round' => $request->round_id,
            'interviewer_name' => $request->interviewer_name,
            'remarks' => $request->remarks
        ]);

        // Update current_round_id in ats_candidate_details
        $candidate->current_round_id = $request->round_id;
        $candidate->save();

        return redirect()->back()->with('success', 'Remark added successfully.');
    }


}
