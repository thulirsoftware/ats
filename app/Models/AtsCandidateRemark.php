<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtsCandidateRemark extends Model
{
    use HasFactory;

    // Table name (optional if it follows Laravel's naming convention)
    protected $table = 'ats_candidate_remarks';

    // Mass assignable fields
    protected $fillable = [
        'candidate_id',
        'round',
        'interviewer_name',
        'remarks',
        'result',
        'status'
    ];

    // Relationship: Each remark belongs to a candidate
    public function candidate()
    {
        return $this->belongsTo(CandidateDetail::class, 'candidate_id');
    }
    public function interviewRound()
    {
        return $this->belongsTo(AtsInterviewRound::class, 'round', 'id');
    }

}
