<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard instructor
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        $instructorId = Auth::id();

        // total course yang dibuat instructor ini
        $totalCourses = Course::where('instructor_id', $instructorId)->count();

        // total siswa = total enrollments di semua course instruktur ini
        $totalStudents = Course::where('instructor_id', $instructorId)
            ->withCount('enrollments')
            ->get()
            ->sum('enrollments_count');

        // simulasi pendapatan (sementara 0 dulu)
        $estimatedRevenue = 0;

        // daftar course terbaru (untuk tabel "Course Saya")
        $recentCourses = Course::where('instructor_id', $instructorId)
            ->withCount('enrollments')
            ->latest()
            ->take(5)
            ->get();

        return view('instructor.dashboard', compact(
            'totalCourses',
            'totalStudents',
            'estimatedRevenue',
            'recentCourses'
        ));
    }
}
