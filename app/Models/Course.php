<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'instructor_id',
        'title',
        'subtitle',
        'description',
        'short_description',
        'full_description',
        'category',
        'level',
        'status',
        'price',
        'thumbnail',
        'cert_template_path',
        'cert_signature_path',
        'cert_accent_color',
    ];

    /**
     * Instructor pemilik course.
     */
    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    /**
     * Section / bab dalam course ini.
     * ⬅ PENTING: pakai sort_order, BUKAN position.
     */
    public function sections()
    {
        return $this->hasMany(CourseSection::class)
            ->orderBy('sort_order', 'asc');
    }

    /**
     * Lesson lewat section (kalau butuh).
     */
    public function lessons()
    {
        return $this->hasManyThrough(
            CourseLesson::class,
            CourseSection::class,
            'course_id',         // FK di table course_sections (local key table sections ke table courses)
            'course_section_id', // FK di table course_lessons (local key table lessons ke table sections)
            'id',                // PK di table courses (local key table courses)
            'id'                 // PK di table course_sections (local key table sections)
        );
    }

    /**
     * Enrollments (murid yang ikut course ini).
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Ratings dari student.
     */
    public function ratings()
    {
        return $this->hasMany(CourseRating::class);
    }

    /**
     * Helper: Rata-rata rating.
     */
    public function avgRating()
    {
        return round($this->ratings()->avg('rating'), 1) ?: 0;
    }

    /**
     * Helper: Jumlah rating.
     */
    public function ratingCount()
    {
        return $this->ratings()->count();
    }

    /**
     * Quizzes (kalau nanti 1 course punya banyak quiz global).
     * Kalau quiz per-lesson, kamu mungkin tidak butuh relasi ini.
     */
    public function quizzes()
    {
        return $this->hasManyThrough(
            Quiz::class,
            CourseLesson::class,
            'course_id', // asumsi ada course_id di lessons (kalau tidak, hapus saja relasi ini)
            'lesson_id',
            'id',
            'id'
        );
    }
}
