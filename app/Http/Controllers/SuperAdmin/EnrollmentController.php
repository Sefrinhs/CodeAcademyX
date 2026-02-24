<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Course;
use App\Models\LessonProgress;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    /**
     * Tampilkan daftar semua pendaftaran dan progres siswa.
     */
    public function index(Request $request)
    {
        $search = $request->get('q');
        $courseId = $request->get('course_id');

        $query = Enrollment::with(['user', 'course.sections.lessons']);

        // Filter berdasar nama student atau email
        if ($search) {
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Filter berdasar course
        if ($courseId) {
            $query->where('course_id', $courseId);
        }

        $enrollments = $query->latest()->paginate(15)->withQueryString();

        // Olah data progress untuk tiap enrollment
        $enrollments->getCollection()->transform(function ($enrollment) {
            $course = $enrollment->course;
            $user = $enrollment->user;
            
            if (!$course || !$user) {
                $enrollment->progress_percent = 0;
                $enrollment->completed_count = 0;
                $enrollment->total_lessons = 0;
                return $enrollment;
            }

            // Hitung total lessons di course ini
            $totalLessons = 0;
            foreach ($course->sections as $section) {
                $totalLessons += $section->lessons->count();
            }

            // Hitung completed lessons oleh student ini di course ini
            $completedCount = LessonProgress::where('user_id', $user->id)
                ->where('is_completed', true)
                ->whereHas('lesson.section', function($q) use ($course) {
                    $q->where('course_id', $course->id);
                })
                ->count();

            $enrollment->total_lessons = $totalLessons;
            $enrollment->completed_count = $completedCount;
            $enrollment->progress_percent = $totalLessons > 0 
                ? round(($completedCount / $totalLessons) * 100, 1) 
                : 0;

            return $enrollment;
        });

        // Ambil daftar course unik untuk filter (menghindari duplikat judul)
        $courses = Course::select('id', 'title')
            ->orderBy('title')
            ->get()
            ->unique('title');

        return view('superadmin.enrollments.index', compact('enrollments', 'courses', 'search', 'courseId'));
    }
}
