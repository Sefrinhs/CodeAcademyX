<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\LessonProgress;

class ProgressController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil semua course yang user ikuti
        $enrollments = $user->enrollments()->with('course.sections.lessons')->get();

        $progressData = [];

        foreach ($enrollments as $enroll) {

            $course = $enroll->course;
            
            // Hitung total semua lesson dalam course ini
            $totalLessons = $course->sections->flatMap->lessons->count();

            // Ambil lesson yang sudah diselesaikan user
            $completedLessons = $user->lessonProgress()
                ->where('course_id', $course->id)
                ->where('is_completed', true)
                ->count();

            // Persentase progress
            $progressPercent = $totalLessons > 0 
                ? (($completedLessons >= $totalLessons) ? 100 : floor(($completedLessons / $totalLessons) * 100)) 
                : 0;

            $progressData[] = [
                'course'      => $course->title,
                'category'    => $course->category,
                'percent'     => $progressPercent,
                'completed'   => $completedLessons,
                'total'       => $totalLessons
            ];
        }

        return view('progress.index', compact('progressData'));
    }

    /**
     * Tandai lesson sebagai selesai via AJAX
     */
    public function markComplete(\Illuminate\Http\Request $request, \App\Models\Course $course, \App\Models\CourseLesson $lesson)
    {
        $user = Auth::user();

        // 1. Simpan / update progress
        // Pastikan tabel lesson_progress ada dan model LessonProgress sudah dibuat
        LessonProgress::updateOrCreate(
            [
                'user_id'   => $user->id,
                'course_id' => $course->id,
                'lesson_id' => $lesson->id
            ],
            [
                'is_completed' => true,
                'completed_at' => now(),
            ]
        );

        // 2. Cek apakah semua lesson di course ini sudah selesai?
        // Hitung total lesson di course
        $totalLessons = $course->lessons()->count();

        // Hitung lesson yang sudah diselesaikan user di course ini
        $completedCount = LessonProgress::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('is_completed', true)
            ->count();

        $allCompleted = ($completedCount >= $totalLessons && $totalLessons > 0);
        $certificateUrl = null;

        // 3. Jika semua selesai, generate sertifikat (jika belum ada)
        if ($allCompleted) {
            $cert = \App\Models\Certificate::firstOrCreate(
                [
                    'user_id'   => $user->id,
                    'course_id' => $course->id,
                ],
                [
                    'certificate_code' => 'CERT-' . strtoupper(uniqid()),
                    'issued_at'        => now(),
                ]
            );

            $certificateUrl = route('certificates.show', $course->id);
        }

        return response()->json([
            'success'        => true,
            'completedCount' => $completedCount,
            'totalLessons'   => $totalLessons,
            'allCompleted'   => $allCompleted,
            'certificateUrl' => $certificateUrl,
            'message'        => 'Lesson marked as complete.'
        ]);
    }
}
