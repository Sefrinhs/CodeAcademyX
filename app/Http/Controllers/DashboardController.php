<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard utama untuk user (role student / default).
     */
    public function index(Request $request)
    {
        // Pastikan sudah login
        $user = Auth::user();
        if (! $user) {
            return redirect()->route('login');
        }

        // ===========================
        // 1. COURSE YANG DIAMBIL USER
        // ===========================
        // Ambil maksimal 3 course terakhir yang di-enroll user
        $myCourses = Enrollment::with('course')
            ->where('user_id', $user->id)
            ->latest()
            ->limit(3)
            ->get()
            ->pluck('course')      // ambil hanya model Course
            ->filter();            // buang null kalau ada enroll tanpa course

        // Jika belum ada enrollment sama sekali → tampilkan contoh dummy
        if ($myCourses->isEmpty()) {
            $myCourses = collect([
                (object) ['id' => 1, 'title' => 'Frontend Development', 'thumbnail' => null, 'category' => 'Web', 'level' => 'Beginner', 'lessons_count' => 10],
                (object) ['id' => 2, 'title' => 'Backend Engineering', 'thumbnail' => null, 'category' => 'Web', 'level' => 'Advanced', 'lessons_count' => 12],
                (object) ['id' => 3, 'title' => 'UI/UX Design', 'thumbnail' => null, 'category' => 'Design', 'level' => 'Intermediate', 'lessons_count' => 8],
            ]);
        }

        // ===========================
        // 2. MARKETPLACE MINI DI DASHBOARD
        // ===========================
        
        // Ambil ID course yang sudah dimiliki user agar tidak muncul lagi di marketplace
        $enrolledIds = Enrollment::where('user_id', $user->id)->pluck('course_id');

        // Ambil beberapa course terbaru (selain yang sudah dimiliki)
        $market = Course::where('status', 'published')
            ->whereNotIn('id', $enrolledIds)
            ->latest()
            ->limit(9)
            ->get();

        // Jika tabel course masih kosong (atau semua course sudah dibeli) → tampilkan dummy ATAU biarkan kosong
        // (Opsional: kalau mau strict, hapus dummy ini. Tapi kita biarkan sbg fallback jika develop baru init db)
        if ($market->isEmpty() && Course::count() == 0) {
            $market = collect([
                (object) ['id' => 1, 'title' => 'HTML & CSS Fundamentals', 'thumbnail' => null, 'price' => 0, 'category' => 'Web', 'level' => 'Beginner', 'instructor' => (object)['name' => 'John Doe']],
                (object) ['id' => 2, 'title' => 'Laravel for Beginners', 'thumbnail' => null, 'price' => 0, 'category' => 'Web', 'level' => 'Beginner', 'instructor' => (object)['name' => 'Jane Doe']],
                (object) ['id' => 3, 'title' => 'Intro to Database Systems', 'thumbnail' => null, 'price' => 0, 'category' => 'Data', 'level' => 'Intermediate', 'instructor' => (object)['name' => 'Bob Smith']],
            ]);
        }

        // ===========================
        // 3. DATA DUMMY PROGRESS / ACTIVITY
        // ===========================
        // ===========================
        // 3. STATISTICS DATA
        // ===========================
        $totalEnrolled     = Enrollment::where('user_id', $user->id)->count();
        $totalCertificates = \App\Models\Certificate::where('user_id', $user->id)->count();
        $completedCourses  = $totalCertificates; 
        $activeCourses     = max(0, $totalEnrolled - $completedCourses);

        $stats = [
            'total'     => $totalEnrolled,
            'active'    => $activeCourses,
            'completed' => $completedCourses,
        ];

        // Kirim ke view dashboard.index
        return view('dashboard.index', [
            'user'      => $user,
            'myCourses' => $myCourses,
            'market'    => $market,
            'stats'     => $stats,
        ]);
    }
}
