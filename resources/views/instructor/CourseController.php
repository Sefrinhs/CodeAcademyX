<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * List semua course milik instructor ini.
     */
    public function index(Request $request)
    {
        $instructorId = Auth::id();

        $courses = Course::where('instructor_id', $instructorId)
            ->withCount('enrollments')
            ->latest()
            ->get();

        return view('instructor.courses.index', compact('courses'));
    }

    /**
     * Form create course.
     */
    public function create()
    {
        return view('instructor.courses.create');
    }

    /**
     * Simpan course baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category'    => ['nullable', 'string', 'max:255'],
            'level'       => ['nullable', 'string', 'max:255'],
            'price'       => ['nullable', 'numeric', 'min:0'],
        ]);

        $data['instructor_id'] = Auth::id();
        $data['status']        = 'draft';

        Course::create($data);

        return redirect()
            ->route('instructor.courses.index')
            ->with('ok', 'Course berhasil dibuat.');
    }

    /**
     * Form edit course.
     */
    public function edit(Course $course)
    {
        // Pastikan course milik instructor yang login
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('instructor.courses.edit', compact('course'));
    }

    /**
     * Update course.
     */
    public function update(Request $request, Course $course)
    {
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category'    => ['nullable', 'string', 'max:255'],
            'level'       => ['nullable', 'string', 'max:255'],
            'price'       => ['nullable', 'numeric', 'min:0'],
            'status'      => ['required', 'in:draft,published,archived'],
        ]);

        $course->update($data);

        return redirect()
            ->route('instructor.courses.index')
            ->with('ok', 'Course berhasil diperbarui.');
    }

    /**
     * Hapus course.
     */
    public function destroy(Course $course)
    {
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $course->delete();

        return back()->with('ok', 'Course berhasil dihapus.');
    }

    /**
     * Kelola konten/materi course.
     * (sementara boleh dummy dulu)
     */
    public function contents(Course $course)
    {
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        // sementara kosong / dummy
        $sections = [];

        return view('instructor.courses.contents', compact('course', 'sections'));
    }

    /**
     * Daftar siswa yang ikut course ini.
     */
    public function students(Course $course)
    {
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $students = $course->enrollments()
            ->with('student') // kalau di Enrollment ada relasi student()
            ->get();

        return view('instructor.courses.students', compact('course', 'students'));
    }
}
