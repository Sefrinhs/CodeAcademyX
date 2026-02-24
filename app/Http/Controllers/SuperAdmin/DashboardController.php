<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Transaction;
use App\Models\Enrollment;

class DashboardController extends Controller
{
    public function index()
    {
        // =========================
        // 1. STATISTIK USER
        // =========================
        $totalUsers = User::count();

        // User baru 30 hari terakhir
        $newUsersLast30 = User::where('created_at', '>=', now()->subDays(30))->count();

        // Data user berdasarkan role → superadmin / instructor / student
        $roleStats = User::selectRaw('role, COUNT(*) as count')
            ->groupBy('role')
            ->pluck('count', 'role');


        // =========================
        // 2. STATISTIK COURSE
        // =========================
        $totalCourses = Course::count();

        // course yang aktif/published
        $activeCourses = Course::where('status', 'published')->count();

        // pending review (ubah nilai "pending" sesuai database kamu)
        $pendingReviews = Course::where('status', 'pending')->count();


        // =========================
        // 3. ENROLLMENT
        // =========================
        $totalEnrollments = Enrollment::count();


        // =========================
        // 4. REVENUE
        // =========================
        $successStatuses = ['success', 'capture', 'settlement'];

        // Total semua revenue
        $totalRevenue = Transaction::whereIn('transaction_status', $successStatuses)->sum('amount') ?? 0;

        // Earnings bulan ini saja
        $monthlyRevenue = Transaction::whereIn('transaction_status', $successStatuses)
            ->whereBetween('created_at', [
                now()->startOfMonth(),
                now()->endOfMonth(),
            ])
            ->sum('amount') ?? 0;


        // =========================
        // 5. TOP COURSES
        // =========================
        $topCourses = Course::withCount('enrollments')
            ->orderBy('enrollments_count', 'desc')
            ->take(5)
            ->get();


        // =========================
        // 6. KIRIM DATA KE VIEW
        // =========================
        return view('superadmin.dashboard', [
            'totalUsers'        => $totalUsers,
            'newUsersLast30'    => $newUsersLast30,
            'roleStats'         => $roleStats,

            'totalCourses'      => $totalCourses,
            'activeCourses'     => $activeCourses,
            'pendingReviews'    => $pendingReviews,

            'totalEnrollments'  => $totalEnrollments,

            'totalRevenue'      => $totalRevenue,
            'monthlyRevenue'    => $monthlyRevenue,

            'topCourses'        => $topCourses,
        ]);
    }
}
