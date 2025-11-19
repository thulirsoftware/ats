<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtsJob extends Model
{
    use HasFactory;


    protected $fillable = [
        'title',
        'position_type',
        'location',
        'description',
        'is_fresher',
        'experience_start',
        'experience_end',
        'preferred_skills'
    ];
    protected $casts = [
        'preferred_skills' => 'array',
    ];
}
