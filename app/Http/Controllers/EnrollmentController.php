<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Course;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    /**
     * Halaman "My Courses" (course yang diikuti student).
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Ambil enrollment dengan course dan count lessons
        $enrollments = Enrollment::with(['course' => function($q) {
                $q->withCount('lessons'); 
            }])
            ->where('user_id', $user->id)
            ->get();

        // Ubah ke koleksi course + hitung progress
        $myCourses = $enrollments->map(function ($enrollment) use ($user) {
            $course = $enrollment->course;

            if (! $course) {
                return null;
            }

            // 1. Total Lesson
            $totalLessons = $course->lessons_count ?? 0;

            // 2. Completed Lesson (query manual ke table lesson_progress)
            $completedLessons = \Illuminate\Support\Facades\DB::table('lesson_progress')
                ->where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->where('is_completed', true)
                ->count();

            // 3. Hitung Persentase
            if ($totalLessons > 0) {
                // Gunakan floor agar 99.9% tidak dibulatkan ke 100% (hanya 100% murni yang boleh tampil 100)
                $percentage = ($completedLessons >= $totalLessons) ? 100 : floor(($completedLessons / $totalLessons) * 100);
            } else {
                $percentage = 0;
            }

            // [AUTO-RECOVERY] Jika progres 100% tapi sertifikat belum terbit
            if ($percentage == 100 && $totalLessons > 0) {
                \App\Models\Certificate::firstOrCreate(
                    [
                        'user_id'   => $user->id,
                        'course_id' => $course->id,
                    ],
                    [
                        'certificate_code' => 'CERT-' . strtoupper(uniqid()),
                        'issued_at'        => now(),
                    ]
                );
            }

            $course->progress_percentage = $percentage;
            $course->enrollment_id = $enrollment->id;

            return $course;
        })->filter()->values();

        return view('enroll.index', compact('myCourses'));
    }

    /**
     * (Opsional) Enroll manual ke course tanpa payment.
     */
    public function store(Request $request, Course $course)
    {
        Enrollment::firstOrCreate([
            'user_id'   => $request->user()->id,
            'course_id' => $course->id,
        ]);

        return back()->with('ok', 'Kamu berhasil mendaftar course ini.');
    }

    /**
     * (Opsional) Unenroll / keluar dari course.
     */
    public function destroy(Request $request, Enrollment $enrollment)
    {
        // Simple authorization: hanya pemilik enrollment yang boleh keluar
        if ($enrollment->user_id !== $request->user()->id) {
            abort(403);
        }

        $enrollment->delete();

        return back()->with('ok', 'Kamu keluar dari course ini.');
    }
}
