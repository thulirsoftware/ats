<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateExperience extends Model
{
    use HasFactory;

    protected $table = 'ats_candidate_experience';

    protected $fillable = [
        'candidate_id', 'company', 'job_role', 'years_of_experience', 'skills'
    ];

    public function candidate()
    {
        return $this->belongsTo(CandidateDetail::class, 'candidate_id');
    }
}
