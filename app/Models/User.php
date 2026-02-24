<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use App\Models\Enrollment;
use App\Models\LessonProgress;
use App\Models\Course;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Kolom yang boleh diisi mass-assignment
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',          // student / instructor / superadmin
        'is_active',
        'photo',
    ];

    /**
     * Casting kolom
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    /**
     * Semua course yang di-enroll user (student)
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Course yang diikuti user → mempermudah akses
     */
    public function coursesEnrolled()
    {
        return $this->belongsToMany(
            Course::class,
            'enrollments',
            'user_id',
            'course_id'
        )->withTimestamps();
    }

    /**
     * Jika user adalah instructor → course yang dia buat
     */
    public function coursesTaught()
    {
        return $this->hasMany(Course::class, 'instructor_id');
    }

    /**
     * Progress belajar user (tiap lesson)
     */
    public function lessonProgress()
    {
        return $this->hasMany(LessonProgress::class);
    }

    /**
     * Ratings yang pernah diberikan user.
     */
    public function ratings()
    {
        return $this->hasMany(CourseRating::class);
    }

    /**
     * Cek apakah user sudah memberikan rating pada course tertentu.
     */
    public function hasRated($courseId)
    {
        return $this->ratings()->where('course_id', $courseId)->exists();
    }

    /**
     * Cek apakah user sudah menyelesaikan lesson tertentu
     */
    public function hasCompletedLesson($lessonId)
    {
        return $this->lessonProgress()
            ->where('lesson_id', $lessonId)
            ->where('is_completed', true)
            ->exists();
    }

    /**
     * Cek apakah user sudah enroll course tertentu
     */
    public function isEnrolled($courseId)
    {
        return $this->enrollments()->where('course_id', $courseId)->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS ROLE
    |--------------------------------------------------------------------------
    */

    public function isStudent()
    {
        return $this->role === 'student';
    }

    public function isInstructor()
    {
        return $this->role === 'instructor';
    }

    public function isSuperAdmin()
    {
        return $this->role === 'superadmin';
    }
}
