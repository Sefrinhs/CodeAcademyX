<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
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

        // Hitung total pendapatan dari transaksi yang sukses pada course milik instruktur ini
        $estimatedRevenue = \App\Models\Transaction::whereHas('course', function($q) use ($instructorId) {
                $q->where('instructor_id', $instructorId);
            })
            ->whereIn('transaction_status', ['success', 'capture', 'settlement'])
            ->sum('amount');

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
