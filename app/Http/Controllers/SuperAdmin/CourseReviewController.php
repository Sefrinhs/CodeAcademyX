<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Facades\Storage;

class CourseReviewController extends Controller
{
    /**
     * Tampilkan daftar course untuk direview superadmin.
     * Route utama: GET /superadmin/courses
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');  
        $search = $request->get('q');

        // Query dasar
        $query = Course::with('instructor');

        /**
         * Filter status
         */
        if ($status !== 'all' && $status !== '') {
            $query->where('status', $status);
        }

        /**
         * Search berdasarkan judul
         */
        if (!empty($search)) {
            $query->where('title', 'LIKE', "%{$search}%");
        }

        /**
         * Paginate → 9 card per halaman
         */
        $courses = $query->latest()->paginate(9)->withQueryString();

        // Count for each status
        $counts = [
            'all'       => Course::count(),
            'pending'   => Course::where('status', 'pending')->count(),
            'published' => Course::where('status', 'published')->count(),
            'rejected'  => Course::where('status', 'rejected')->count(),
            'draft'     => Course::where('status', 'draft')->count(),
            'archived'  => Course::where('status', 'archived')->count(),
        ];

        return view('superadmin.courses.index', [
            'courses' => $courses,
            'status'  => $status,
            'search'  => $search,
            'counts'  => $counts,
        ]);
    }


    /**
     * Tampilkan detail lengkap course untuk SuperAdmin.
     * Route: GET /superadmin/courses/{course}
     */
    public function show(Course $course)
    {
        // Eager load semua relasi yang dibutuhkan
        $course->load([
            'instructor',
            'sections.lessons' => function ($query) {
                $query->orderBy('sort_order', 'asc');
            },
            'enrollments.user',
            'ratings'
        ]);

        // Load quizzes dari sections
        $sectionIds = $course->sections->pluck('id');
        $quizzes = \App\Models\Quiz::whereHas('lesson', function ($query) use ($sectionIds) {
                $query->whereIn('course_section_id', $sectionIds);
            })
            ->with(['section', 'questions'])
            ->get();

        // Hitung statistics
        $totalSections = $course->sections->count();
        $totalLessons = $course->sections->sum(fn($section) => $section->lessons->count());
        $totalQuizzes = $quizzes->count();
        $totalStudents = $course->enrollments->count();

        // Hitung average rating
        $avgRating = $course->avgRating();
        $ratingCount = $course->ratingCount();

        // Hitung student progress untuk setiap student
        $studentsWithProgress = $course->enrollments->map(function ($enrollment) use ($totalLessons) {
            $user = $enrollment->user;
            
            // Hitung berapa lesson yang sudah completed
            $completedLessons = \App\Models\LessonProgress::where('user_id', $user->id)
                ->whereHas('lesson.section', function ($query) use ($enrollment) {
                    $query->where('course_id', $enrollment->course_id);
                })
                ->where('is_completed', true)
                ->count();

            // Hitung completion percentage
            $completionPercentage = $totalLessons > 0 
                ? round(($completedLessons / $totalLessons) * 100, 1) 
                : 0;

            return [
                'user' => $user,
                'enrolled_at' => $enrollment->created_at,
                'completed_lessons' => $completedLessons,
                'total_lessons' => $totalLessons,
                'completion_percentage' => $completionPercentage,
            ];
        });

        // Hitung average completion rate
        $avgCompletionRate = $totalStudents > 0 
            ? round($studentsWithProgress->avg('completion_percentage'), 1) 
            : 0;

        return view('superadmin.courses.show', [
            'course' => $course,
            'quizzes' => $quizzes,
            'studentsWithProgress' => $studentsWithProgress,
            'stats' => [
                'total_sections' => $totalSections,
                'total_lessons' => $totalLessons,
                'total_quizzes' => $totalQuizzes,
                'total_students' => $totalStudents,
                'avg_rating' => $avgRating,
                'rating_count' => $ratingCount,
                'avg_completion_rate' => $avgCompletionRate,
            ],
        ]);
    }


    /**
     * Approve course (ubah status menjadi published)
     * Route: PATCH /superadmin/courses/{course}/approve
     */
    public function approve(Course $course)
    {
        $course->update([
            'status' => 'published',
        ]);

        return back()->with('ok', 'Course berhasil disetujui dan dipublikasikan.');
    }

    /**
     * Reject course (ubah status menjadi rejected)
     * Route: PATCH /superadmin/courses/{course}/reject
     */
    public function reject(Course $course)
    {
        // Batasi hanya course yang bukan rejected yang boleh direject
        if ($course->status === 'rejected') {
            return back()->with('error', 'Course sudah dalam status ditolak.');
        }

        $course->update([
            'status' => 'rejected',
        ]);

        return back()->with('ok', 'Course berhasil ditolak.');
    }

    /**
     * Delete course (hapus permanent)
     * Route: DELETE /superadmin/courses/{course}
     */
    public function destroy(Course $course)
    {
        // Superadmin can delete any course
        $course->delete();

        return redirect()
            ->route('superadmin.courses.index')
            ->with('ok', 'Course berhasil dihapus.');
    }

    /**
     * Form edit course untuk SuperAdmin.
     */
    public function edit(Course $course)
    {
        return view('superadmin.courses.edit', compact('course'));
    }

    /**
     * Update course oleh SuperAdmin.
     */
    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'title'             => ['required', 'string', 'max:255'],
            'subtitle'          => ['nullable', 'string', 'max:255'],
            'description'       => ['nullable', 'string'],
            'short_description' => ['nullable', 'string'],
            'full_description'  => ['nullable', 'string'],
            'category'          => ['nullable', 'string', 'max:255'],
            'level'             => ['nullable', 'string', 'max:255'],
            'status'            => ['required', 'in:draft,pending,published,archived,rejected'],
            'price'             => ['nullable', 'numeric', 'min:0'],
            'thumbnail'         => ['nullable', 'image', 'max:2048'],
        ]);

        $data['price'] ??= 0;

        // Handle Thumbnail Upload
        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail if exists
            if ($course->thumbnail && Storage::disk('public')->exists($course->thumbnail)) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            
            $data['thumbnail'] = $request->file('thumbnail')->store('courses', 'public');
        }

        $course->update($data);

        return redirect()
            ->route('superadmin.courses.index')
            ->with('ok', 'Course berhasil diperbarui oleh Admin.');
    }
}
