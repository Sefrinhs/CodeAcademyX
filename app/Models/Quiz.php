<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $fillable = [
        'lesson_id',
        'title',
        'time_limit',
        'passing_score',
    ];

    public function lesson()
    {
        return $this->belongsTo(CourseLesson::class, 'lesson_id');
    }

    public function section()
    {
        return $this->hasOneThrough(
            CourseSection::class,
            CourseLesson::class,
            'id', // Foreign key on course_lessons
            'id', // Foreign key on course_sections
            'lesson_id', // Local key on quizzes
            'course_section_id' // Local key on course_lessons
        );
    }

    public function questions()
    {
        return $this->hasMany(QuizQuestion::class);
    }

    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }
}
