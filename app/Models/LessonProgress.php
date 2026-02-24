<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LessonProgress extends Model
{
    use HasFactory;

    protected $table = 'lesson_progress';

    protected $fillable = [
        'user_id',
        'course_id',
        'lesson_id',
        'is_completed',
        'last_position',
        'completed_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    // User yang mengerjakan lesson
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Course terkait progress
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Lesson (module) — tabelnya course_lessons
    public function lesson()
    {
        return $this->belongsTo(CourseLesson::class, 'lesson_id');
    }
}
