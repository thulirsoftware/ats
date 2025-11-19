<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateEducation extends Model
{
    use HasFactory;

    protected $table = 'ats_candidate_education';

    protected $fillable = [
        'candidate_id',
        'qualification',
        'institute_name',
        'year_of_passing',
        'gpa_percentage'
    ];

    public function candidate()
    {
        return $this->belongsTo(CandidateDetail::class, 'candidate_id');
    }
}
