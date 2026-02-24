<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstructorApplication extends Model
{
    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'bio',
        'expertise_area',
        'planned_course_title',
        'planned_course_category',
        'planned_course_level',
        'planned_course_description',
        'portfolio_url',
        'status',
        'admin_notes',
    ];
}
