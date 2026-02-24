<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\CourseLesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    /**
     * List semua course milik instructor ini.
     */
    public function index(Request $request)
    {
        $instructorId = Auth::id();

        // PAKAI instructor_id, BUKAN created_by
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
            'title'             => ['required', 'string', 'max:255'],
            'subtitle'          => ['nullable', 'string', 'max:255'],
            'description'       => ['nullable', 'string'],
            'short_description' => ['nullable', 'string'],
            'full_description'  => ['nullable', 'string'],
            'category'          => ['nullable', 'string', 'max:255'],
            'level'             => ['nullable', 'string', 'max:255'],
            'status'            => ['required', 'in:draft,pending,archived'], // published/rejected only via admin review
            'price'             => ['nullable', 'numeric', 'min:0'],
            'thumbnail'         => ['nullable', 'image', 'max:2048'],
            'cert_template'     => ['nullable', 'image', 'max:2048'],
            'cert_signature'    => ['nullable', 'image', 'max:1024'],
            'cert_accent_color' => ['nullable', 'string', 'max:7'],
        ]);

        // PAKAI instructor_id
        $data['instructor_id'] = Auth::id();
        $data['price'] ??= 0;

        // Handle Thumbnail Upload
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('courses', 'public');
        }

        // Handle Cert Template
        if ($request->hasFile('cert_template')) {
            $data['cert_template_path'] = $request->file('cert_template')->store('courses/certs', 'public');
        }

        // Handle Cert Signature
        if ($request->hasFile('cert_signature')) {
            $data['cert_signature_path'] = $request->file('cert_signature')->store('courses/certs', 'public');
        }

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
        // Pastikan ini course milik instructor login
        if ($course->instructor_id !== Auth::id()) {
            abort(403);
        }

        return view('instructor.courses.edit', compact('course'));
    }

    /**
     * Update course.
     */
    public function update(Request $request, Course $course)
    {
        if ($course->instructor_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validate([
            'title'             => ['required', 'string', 'max:255'],
            'subtitle'          => ['nullable', 'string', 'max:255'],
            'description'       => ['nullable', 'string'],
            'short_description' => ['nullable', 'string'],
            'full_description'  => ['nullable', 'string'],
            'category'          => ['nullable', 'string', 'max:255'],
            'level'             => ['nullable', 'string', 'max:255'],
            'status'            => [
                'required', 
                function($attribute, $value, $fail) use ($course) {
                    $allowed = ['draft', 'pending', 'archived'];
                    if ($course->status === 'published') $allowed[] = 'published';
                    if ($course->status === 'rejected') $allowed[] = 'rejected';
                    
                    if (!in_array($value, $allowed)) {
                        $fail("Status " . $value . " tidak diizinkan. Silakan pilih Draft atau Pending.");
                    }
                }
            ],
            'price'             => ['nullable', 'numeric', 'min:0'],
            'thumbnail'         => ['nullable', 'image', 'max:2048'],
            'cert_template'     => ['nullable', 'image', 'max:2048'],
            'cert_signature'    => ['nullable', 'image', 'max:1024'],
            'cert_accent_color' => ['nullable', 'string', 'max:7'],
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

        // Handle Cert Template
        if ($request->hasFile('cert_template')) {
            if ($course->cert_template_path) {
                Storage::disk('public')->delete($course->cert_template_path);
            }
            $data['cert_template_path'] = $request->file('cert_template')->store('courses/certs', 'public');
        }

        // Handle Cert Signature
        if ($request->hasFile('cert_signature')) {
            if ($course->cert_signature_path) {
                Storage::disk('public')->delete($course->cert_signature_path);
            }
            $data['cert_signature_path'] = $request->file('cert_signature')->store('courses/certs', 'public');
        }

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
            abort(403);
        }

        $course->delete();

        return redirect()
            ->route('instructor.courses.index')
            ->with('ok', 'Course berhasil dihapus.');
    }

    /**
     * Daftar siswa yang ikut course ini.
     */
    public function students(Course $course)
    {
        if ($course->instructor_id !== Auth::id()) {
            abort(403);
        }

        $students = $course->enrollments()
            ->with('student')
            ->get();

        return view('instructor.courses.students', compact('course', 'students'));
    }

    /**
     * Halaman manage CONTENTS (sections & lessons) untuk course ini.
     */
    public function contents(Course $course)
    {
        // pastikan course milik instructor login
        if ($course->instructor_id !== Auth::id()) {
            abort(403);
        }

        // eager load sections + lessons
        $course->load(['sections.lessons']);

        return view('instructor.courses.contents', [
            'course'   => $course,
            'sections' => $course->sections,
        ]);
    }


    /**
     * Simpan SECTION (bab) baru untuk course ini.
     */
    public function storeSection(Request $request, Course $course)
    {
        if ($course->instructor_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $maxSortOrder = CourseSection::where('course_id', $course->id)->max('sort_order');
        $sortOrder = ($maxSortOrder ?? 0) + 1;

        CourseSection::create([
            'course_id'  => $course->id,
            'title'      => $data['title'],
            'sort_order' => $sortOrder,
        ]);

        return back()->with('ok', 'Section berhasil ditambahkan.');
    }

    /**
     * Simpan LESSON baru di dalam sebuah section.
     */
    public function storeLesson(Request $request, Course $course)
    {
        if ($course->instructor_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validate([
            'section_id' => ['required', 'exists:course_sections,id'],
            'title'      => ['required', 'string', 'max:255'],
            'type'       => ['required', 'in:video,text,file,link'],
            'video_url'  => ['nullable', 'string', 'max:500'],
            'link_url'   => ['nullable', 'string', 'max:500'],
            'content'    => ['nullable', 'string'],
            'file'       => ['nullable', 'file', 'max:10240'], // 10 MB
        ]);

        // Pastikan section ini milik course ini
        $section = CourseSection::where('id', $data['section_id'])
            ->where('course_id', $course->id)
            ->firstOrFail();

        $maxSortOrder = CourseLesson::where('course_section_id', $section->id)->max('sort_order');
        $sortOrder = ($maxSortOrder ?? 0) + 1;

        $lessonData = [
            'course_section_id' => $section->id,
            'title'             => $data['title'],
            'type'              => $data['type'],
            'sort_order'        => $sortOrder,
        ];

        switch ($data['type']) {
            case 'video':
                $lessonData['video_url'] = $data['video_url'] ?? null;
                break;

            case 'text':
                $lessonData['content'] = $data['content'] ?? null;
                break;

            case 'file':
                if ($request->hasFile('file')) {
                    $lessonData['file_path'] = $request->file('file')
                        ->store('lessons/files', 'public');
                }
                break;

            case 'link':
                $lessonData['link_url'] = $data['link_url'] ?? null;
                break;
        }

        CourseLesson::create($lessonData);

        return back()->with('ok', 'Lesson berhasil ditambahkan.');
    }
    
}
