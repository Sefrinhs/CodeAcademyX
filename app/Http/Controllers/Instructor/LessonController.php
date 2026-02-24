<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\CourseLesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LessonController extends Controller
{
    /**
     * Simpan lesson baru.
     */
    public function store(Request $request, Course $course, CourseSection $section)
    {
        // Pastikan course & section milik instructor login
        $this->authorizeCourseAndSection($course, $section);

        $data = $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'type'             => ['required', 'in:video,file,text'],
            'video_url'        => ['nullable', 'string', 'max:500'],
            'file_upload'      => ['nullable', 'file', 'max:50240'], // max 50MB
            'description'      => ['nullable', 'string'],
            'duration_minutes' => ['nullable', 'integer', 'min:0'],
            'status'           => ['required', 'in:draft,published'],
            'is_free'          => ['nullable', 'boolean'],
            'sort_order'       => ['nullable', 'integer', 'min:1'],
        ]);

        // relasi ke course & section
        $data['course_id']         = $course->id;
        $data['course_section_id'] = $section->id;
        $data['is_free']           = $request->boolean('is_free');

        // Mapping duration_minutes -> duration (DB column)
        if (isset($data['duration_minutes'])) {
            $data['duration'] = $data['duration_minutes'];
            unset($data['duration_minutes']);
        }

        // Mapping description -> content
        if (isset($data['description'])) {
            $data['content'] = $data['description'];
            unset($data['description']);
        }

        // Handle File Upload
        if ($request->hasFile('file_upload')) {
            $data['file_path'] = $request->file('file_upload')->store('lessons', 'public');
        }

        // Auto increment sort_order if not provided
        if (empty($data['sort_order'])) {
             $lastOrder = CourseLesson::where('course_section_id', $section->id)->max('sort_order') ?? 0;
             $data['sort_order'] = $lastOrder + 1;
        }

        CourseLesson::create($data);

        return back()->with('ok', 'Lesson berhasil dibuat.');
    }

    /**
     * Update lesson.
     */
    public function update(
        Request $request,
        Course $course,
        CourseSection $section,
        CourseLesson $lesson
    ) {
        $this->authorizeCourseAndSection($course, $section);
        $this->ensureLessonBelongsToSection($section, $lesson);

        $data = $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'type'             => ['required', 'in:video,file,text'],
            'video_url'        => ['nullable', 'string', 'max:500'],
            'file_upload'      => ['nullable', 'file', 'max:50240'],
            'description'      => ['nullable', 'string'],
            'duration_minutes' => ['nullable', 'integer', 'min:0'],
            'status'           => ['required', 'in:draft,published'],
            'is_free'          => ['nullable', 'boolean'],
            'sort_order'       => ['nullable', 'integer', 'min:1'],
        ]);

        $data['is_free'] = $request->boolean('is_free');

        // Mapping duration_minutes -> duration
        if (isset($data['duration_minutes'])) {
            $data['duration'] = $data['duration_minutes'];
            unset($data['duration_minutes']);
        }

        // Mapping description -> content
        // Mapping description -> content
        if (isset($data['description'])) {
            $data['content'] = $data['description'];
            unset($data['description']);
        }

        // Handle File Upload
        if ($request->hasFile('file_upload')) {
            // Delete old file if exists
            if ($lesson->file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($lesson->file_path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($lesson->file_path);
            }
            $data['file_path'] = $request->file('file_upload')->store('lessons', 'public');
        }

        $lesson->update($data);

        return back()->with('ok', 'Lesson berhasil diperbarui.');
    }

    /**
     * Hapus lesson.
     */
    public function destroy(
        Course $course,
        CourseSection $section,
        CourseLesson $lesson
    ) {
        $this->authorizeCourseAndSection($course, $section);
        $this->ensureLessonBelongsToSection($section, $lesson);

        $lesson->delete();

        return back()->with('ok', 'Lesson berhasil dihapus.');
    }

    // ==========================
    // Helper
    // ==========================

    /**
     * Pastikan:
     * - course milik instructor login
     * - section milik course tsb
     */
    protected function authorizeCourseAndSection(Course $course, CourseSection $section): void
    {
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Tidak boleh mengakses course ini.');
        }

        if ($section->course_id !== $course->id) {
            abort(404);
        }
    }

    /**
     * Pastikan lesson ini memang milik section tsb.
     */
    protected function ensureLessonBelongsToSection(CourseSection $section, CourseLesson $lesson): void
    {
        if ($lesson->course_section_id !== $section->id) {
            abort(404);
        }
    }
}
