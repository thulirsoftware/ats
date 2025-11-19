<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateDetail extends Model
{
    use HasFactory;

    protected $table = 'ats_candidate_details';

    // Add all fields you want to allow for mass assignment here
    protected $fillable = [
        'name',
        'email',
        'phone',
        'date_of_birth',
        'address',
        'gender',
        'resume',
        'linkedin_profile',
        'skills',
        'current_round_id',
        'status',
        'job_id',
        'score'

    ];

    public function educations()
    {
        return $this->hasMany(CandidateEducation::class, 'candidate_id');
    }

    public function experiences()
    {
        return $this->hasMany(CandidateExperience::class, 'candidate_id');
    }
    public function job()
    {
        return $this->belongsTo(AtsJob::class, 'job_id');
    }
    public function remarks()
    {
        return $this->hasMany(AtsCandidateRemark::class, 'candidate_id');
    }
    public function currentRound()
    {
        return $this->belongsTo(AtsInterviewRound::class, 'current_round_id');
    }
}
