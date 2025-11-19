<?php
namespace App\Http\Controllers;

use App\Models\AtsJob;
use App\Models\CandidateDetail;
use Doctrine\Inflector\Rules\English\InflectorFactory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Smalot\PdfParser\Parser;


class CandidateController extends Controller
{
    public function store(Request $request)
    {
        // Define validation rules
        $rules = [
            'job_id' => 'required|exists:ats_jobs,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'required|date',
            'address' => 'nullable|string',
            'gender' => 'required|in:male,female,others',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'linkedin_profile' => 'nullable|url',
            'skills' => 'nullable|string',
            'experience_status' => 'required|in:fresher,experienced',

            // ✅ Education rules
            'educations' => 'required|array|min:1',
            'educations.*.qualification' => 'required|string|max:255',
            'educations.*.institute_name' => 'required|string|max:255',
            'educations.*.year_of_passing' => 'required|integer',
            'educations.*.gpa_percentage' => 'nullable|string|max:10',

            // ✅ Experience rules (only if experienced)
            'experiences' => 'required_if:experience_status,experienced|array',
            'experiences.*.company' => 'required_with:experiences|string|max:255',
            'experiences.*.job_role' => 'required_with:experiences|string|max:255',
            'experiences.*.years_of_experience' => 'required_with:experiences|numeric',
            'experiences.*.skills' => 'nullable|string|max:255'
        ];


        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Handle resume upload
        $resumePath = null;
        $score = 0;
        $matchedSkills = [];

        if ($request->hasFile('resume')) {
            $file = $request->file('resume');
            $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();
            $resumePath = $file->storeAs('resumes', $filename, 'public');

            // ✅ Check resume skills & calculate score
            if ($file->getClientOriginalExtension() === 'pdf') {
                $parser = new \Smalot\PdfParser\Parser();
                $pdf = $parser->parseFile($file->getPathname());
                $text = strtolower($pdf->getText());

                // Get job preferred skills
                $job = AtsJob::findOrFail($request->job_id);
                $preferredSkills = $job->preferred_skills;
                if (is_string($preferredSkills)) {
                    $preferredSkills = json_decode($preferredSkills, true);
                }

                if (is_array($preferredSkills) && count($preferredSkills) > 0) {
                    $perSkillScore = 100 / count($preferredSkills);
                    foreach ($preferredSkills as $skill) {
                        if (str_contains($text, strtolower($skill))) {
                            $score += $perSkillScore;
                            $matchedSkills[] = $skill;
                        }
                    }
                }
            }
        }

        // Create candidate record with score
        $candidate = CandidateDetail::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'address' => $request->address,
            'gender' => $request->gender,
            'resume' => $resumePath,
            'linkedin_profile' => $request->linkedin_profile,
            'skills' => $request->skills,
            'status' => 'active',
            'job_id' => $request->job_id,
            'score' => round($score), // ✅ new field
            'skills_matched' => json_encode($matchedSkills), // ✅ new field
        ]);

        // Add education records
        foreach ($request->educations as $education) {
            $candidate->educations()->create([
                'qualification' => $education['qualification'],
                'institute_name' => $education['institute_name'],
                'year_of_passing' => $education['year_of_passing'],
                'gpa_percentage' => $education['gpa_percentage'] ?? null,
            ]);
        }

        // Add experience records if applicable
        if ($request->experience_status == 'experienced' && $request->has('experiences')) {
            foreach ($request->experiences as $experience) {
                $candidate->experiences()->create([
                    'company' => $experience['company'],
                    'job_role' => $experience['job_role'],
                    'years_of_experience' => $experience['years_of_experience'],
                    'skills' => $experience['skills'] ?? null,
                ]);
            }
        }

        return redirect()->route('user.dashboard')->with('success', 'Application Submitted Succesfully !');
    }

    public function parseResume(Request $request)
    {
        $request->validate([
            'resume' => 'required|mimes:pdf|max:5120',
        ]);

        $file = $request->file('resume');

        $parser = new Parser();
        $pdf = $parser->parseFile($file->getPathname());
        $extracted = $pdf->getText();

        // --- Regex extractors ---
        $name = $this->extractName($extracted);
        $email = $this->extractEmail($extracted);
        $phone = $this->extractPhone($extracted);
        $skills = $this->extractSkills($extracted);

        return response()->json([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'skills' => $skills,
        ]);
    }

    /* ---------- Helpers ---------- */
    private function extractName($text)
    {
        // Take first non-empty line as name
        $lines = preg_split('/\r\n|\r|\n/', trim($text));
        return $lines[0] ?? null;
    }

    private function extractEmail($text)
    {
        if (preg_match('/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i', $text, $matches)) {
            return $matches[0];
        }
        return null;
    }

    private function extractPhone($text)
    {
        if (preg_match('/(\+91[\s-]?\d{10}|\d{10})/', $text, $matches)) {
            return $matches[0];
        }
        return null;
    }

    private function extractSkills($text)
    {
        // Very simple: look for "FIELD OF INTEREST" or "SKILLS"
        if (preg_match('/FIELD OF INTEREST\s*(.+?)(PROJECTS|EDUCATION|$)/is', $text, $matches)) {
            return trim($matches[1]);
        }
        return null;
    }
    public function uploadResume(Request $request, $jobId)
    {
        $request->validate([
            'resume' => 'required|mimes:pdf|max:2048',
        ]);

        // ✅ Fetch job
        $job = AtsJob::findOrFail($jobId);

        // ✅ Handle preferred_skills (array or JSON string)
        $preferredSkills = $job->preferred_skills;
        if (is_string($preferredSkills)) {
            $preferredSkills = json_decode($preferredSkills, true);
        }

        // ✅ Validate skills array
        if (!$preferredSkills || !is_array($preferredSkills)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid or missing preferred skills for this job.'
            ], 400);
        }

        // ✅ Extract text from uploaded PDF (no storage)
        $parser = new \Smalot\PdfParser\Parser();
        $pdf = $parser->parseFile($request->file('resume')->getPathname());
        $text = strtolower($pdf->getText());

        // ✅ Score calculation
        $score = 0;
        $matchedSkills = [];
        $perSkillScore = 100 / count($preferredSkills);

        foreach ($preferredSkills as $skill) {
            if (str_contains($text, strtolower($skill))) {
                $score += $perSkillScore;
                $matchedSkills[] = $skill;
            }
        }

        // ✅ Return JSON response only
        return response()->json([
            'status' => 'success',
            'message' => 'Resume analyzed successfully!',
            'job_id' => $job->id,
            'score' => round($score),
            'matched_skills' => $matchedSkills,
            'total_skills' => $preferredSkills,
        ], 200);
    }


}
