<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SectionController extends Controller
{
    /**
     * Simpan section baru.
     */
    public function store(Request $request, Course $course)
    {
        // Pastikan course milik instructor login
        $this->authorizeCourse($course);

        $data = $request->validate([
            'title'      => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
        ]);

        // Kalau sort_order kosong → pakai max + 1
        if (empty($data['sort_order'])) {
            $last = $course->sections()->max('sort_order') ?? 0;
            $data['sort_order'] = $last + 1;
        }

        $data['course_id'] = $course->id;

        CourseSection::create($data);

        return back()->with('ok', 'Section berhasil dibuat.');
    }

    /**
     * Update section.
     */
    public function update(Request $request, Course $course, CourseSection $section)
    {
        $this->authorizeCourse($course);
        $this->ensureSectionBelongsToCourse($course, $section);

        $data = $request->validate([
            'title'      => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
        ]);

        $section->update($data);

        return back()->with('ok', 'Section berhasil diperbarui.');
    }

    /**
     * Hapus section.
     */
    public function destroy(Course $course, CourseSection $section)
    {
        $this->authorizeCourse($course);
        $this->ensureSectionBelongsToCourse($course, $section);

        $section->delete();

        return back()->with('ok', 'Section berhasil dihapus.');
    }

    // ==========================
    // Helper
    // ==========================

    protected function authorizeCourse(Course $course): void
    {
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Tidak boleh mengakses course ini.');
        }
    }

    protected function ensureSectionBelongsToCourse(Course $course, CourseSection $section): void
    {
        if ($section->course_id !== $course->id) {
            abort(404);
        }
    }
}
