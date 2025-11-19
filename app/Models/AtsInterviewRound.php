<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtsInterviewRound extends Model
{
    use HasFactory;

    // Table name (optional if it follows Laravel's naming convention)
    protected $table = 'ats_interview_rounds';

    // Mass assignable fields
    protected $fillable = ['name', 'description','display_order'];

}
