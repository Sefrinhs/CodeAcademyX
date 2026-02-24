<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * MARKETPLACE
     *
     * Menampilkan daftar course yang sudah dipublish
     * + fitur search berdasarkan title & category.
     *
     * URL contoh:
     *  - /marketplace
     *  - /marketplace?q=Laravel
     */
    public function index(Request $request)
    {
        // keyword dari input search (navbar / marketplace)
        $search = $request->query('q');

        $query = Course::query()
            ->where('status', 'published');

        // Jika ada keyword, filter berdasarkan title & category
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // Pagination
        $courses = $query
            ->with(['instructor']) // Eager load instructor
            ->latest()
            ->paginate(12)
            ->withQueryString(); 

        // Get unique categories for filter buttons
        $categories = Course::select('category')
            ->where('status', 'published')
            ->distinct()
            ->pluck('category');

        return view('courses.index', [
            'courses'    => $courses,
            'search'     => $search,
            'categories' => $categories,
        ]);
    }

    /**
     * DETAIL COURSE
     *
     * Menampilkan halaman detail course & apakah user sudah enroll.
     */
    public function show(Course $course)
    {
        $user = Auth::user();

        $isEnrolled = false;

        if ($user) {
            $isEnrolled = $course->enrollments()
                ->where('user_id', $user->id)
                ->exists();
        }

        return view('courses.show', [
            'course'     => $course,
            'isEnrolled' => $isEnrolled,
        ]);
    }

    /**
     * HALAMAN BELAJAR COURSE
     *
     * Hanya boleh diakses jika user sudah enroll pada course tsb.
     * Menampilkan section + lesson (jika relasi sudah ada).
     */
    public function learn(Course $course)
    {
        $user = Auth::user();

        // Cek apakah user sudah enroll di course ini
        $isEnrolled = $course->enrollments()
            ->where('user_id', $user->id)
            ->exists();

        if (! $isEnrolled) {
            return redirect()
                ->route('courses.show', $course->id)
                ->with('error', 'Anda belum terdaftar pada course ini.');
        }

        // Ambil section + lesson dengan urutan sort_order
        $sections = $course->sections()
            ->with(['lessons' => function ($q) {
                $q->orderBy('sort_order', 'asc');
            }])
            ->orderBy('sort_order', 'asc')
            ->get();

        // Hitung Progress
        $totalLesson = $course->lessons()->count();
        $completedLesson = 0;
        
        $lessonIds = $course->lessons()->pluck('course_lessons.id');
        $completedLesson = $user->lessonProgress()
            ->whereIn('lesson_id', $lessonIds)
            ->where('is_completed', true)
            ->distinct('lesson_id') // jaga-jaga duplikat
            ->count();
            
        $completed = $totalLesson > 0 ? round(($completedLesson / $totalLesson) * 100) : 0;

        return view('courses.learn', [
            'course'          => $course,
            'sections'        => $sections,
            'totalLesson'     => $totalLesson,
            'completedLesson' => $completedLesson,
            'completed'       => $completed,
        ]);
    }
}
