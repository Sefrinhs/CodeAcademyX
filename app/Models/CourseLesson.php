<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseLesson extends Model
{
    use HasFactory;

    protected $table = 'course_lessons';

    protected $fillable = [
        'course_id',
        'course_section_id',
        'title',
        'type',
        'video_url',
        'file_path',
        'content',
        'duration',
        'is_free',
        'status',
        'sort_order',
    ];

    /**
     * Lesson ini milik course mana
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Lesson ini milik section mana
     */
    public function section()
    {
        return $this->belongsTo(CourseSection::class, 'course_section_id');
    }
}
