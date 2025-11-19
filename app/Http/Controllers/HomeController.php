<?php

namespace App\Http\Controllers;

use App\Models\AtsJob;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $jobs = AtsJob::where('status', 'active')->get();
        return view('user.careers', compact('jobs'));
    }
    public function careerForm(Request $request)
    {
        $job = null;
        if ($request->has('job_id')) {
            $job = AtsJob::find($request->query('job_id'));
        }
        return view('user.career-form',compact('job'));
    }
}
