<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\CourseLesson;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InstructorQuizController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Helper: otorisasi & cek kepemilikan
    |--------------------------------------------------------------------------
    */

    protected function authorizeCourseAndSection(Course $course, CourseSection $section): void
    {
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Tidak boleh mengakses course ini.');
        }

        if ($section->course_id !== $course->id) {
            abort(404, 'Section tidak cocok dengan course.');
        }
    }

    protected function ensureQuizBelongsToSection(CourseSection $section, Quiz $quiz): void
    {
        // Quiz terhubung ke Lesson via lesson_id
        $lesson = $quiz->lesson ?? null;

        if (! $lesson || $lesson->course_section_id !== $section->id) {
            abort(404, 'Quiz tidak ditemukan di section ini.');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | INDEX QUIZ DI SATU SECTION
    |--------------------------------------------------------------------------
    */
    public function index(Course $course, CourseSection $section)
    {
        $this->authorizeCourseAndSection($course, $section);

        // Ambil semua quiz yang lesson-nya ada di section ini
        $quizzes = Quiz::whereHas('lesson', function ($q) use ($section) {
                $q->where('course_section_id', $section->id);
            })
            ->with(['lesson', 'questions'])
            ->get();

        return view('instructor.quizzes.index', [
            'course'  => $course,
            'section' => $section,
            'quizzes' => $quizzes,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | FORM CREATE QUIZ
    |--------------------------------------------------------------------------
    */
    public function create(Course $course, CourseSection $section)
    {
        $this->authorizeCourseAndSection($course, $section);

        // Quiz selalu nempel ke lesson → pilih lesson di section ini
        $lessons = $section->lessons()
            ->orderBy('sort_order')
            ->get();

        return view('instructor.quizzes.create', [
            'course'  => $course,
            'section' => $section,
            'lessons' => $lessons,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN QUIZ BARU
    |--------------------------------------------------------------------------
    */
    public function store(Request $request, Course $course, CourseSection $section)
    {
        $this->authorizeCourseAndSection($course, $section);

        $data = $request->validate([
            'lesson_id'     => ['required', 'exists:course_lessons,id'],
            'title'         => ['required', 'string', 'max:255'],
            'time_limit'    => ['nullable', 'integer', 'min:1'], // menit
            'passing_score' => ['nullable', 'integer', 'min:0', 'max:100'],
        ]);

        // Pastikan lesson benar-benar milik section ini
        $lesson = CourseLesson::findOrFail($data['lesson_id']);
        if ($lesson->course_section_id !== $section->id) {
            abort(404, 'Lesson tidak milik section ini.');
        }

        Quiz::create([
            'lesson_id'     => $lesson->id,
            'title'         => $data['title'],
            'time_limit'    => $data['time_limit'] ?? null,
            'passing_score' => $data['passing_score'] ?? 70,
        ]);

        return redirect()
            ->route('instructor.quizzes.index', [$course->id, $section->id])
            ->with('success', 'Quiz berhasil dibuat.');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT / UPDATE / DELETE QUIZ
    |--------------------------------------------------------------------------
    */
    public function edit(Course $course, CourseSection $section, Quiz $quiz)
    {
        $this->authorizeCourseAndSection($course, $section);
        $this->ensureQuizBelongsToSection($section, $quiz);

        $lessons = $section->lessons()
            ->orderBy('sort_order')
            ->get();

        return view('instructor.quizzes.edit', [
            'course'  => $course,
            'section' => $section,
            'quiz'    => $quiz,
            'lessons' => $lessons,
        ]);
    }

    public function update(Request $request, Course $course, CourseSection $section, Quiz $quiz)
    {
        $this->authorizeCourseAndSection($course, $section);
        $this->ensureQuizBelongsToSection($section, $quiz);

        $data = $request->validate([
            'lesson_id'     => ['required', 'exists:course_lessons,id'],
            'title'         => ['required', 'string', 'max:255'],
            'time_limit'    => ['nullable', 'integer', 'min:1'],
            'passing_score' => ['nullable', 'integer', 'min:0', 'max:100'],
        ]);

        $lesson = CourseLesson::findOrFail($data['lesson_id']);
        if ($lesson->course_section_id !== $section->id) {
            abort(404, 'Lesson tidak milik section ini.');
        }

        $quiz->update([
            'lesson_id'     => $lesson->id,
            'title'         => $data['title'],
            'time_limit'    => $data['time_limit'] ?? null,
            'passing_score' => $data['passing_score'] ?? $quiz->passing_score ?? 70,
        ]);

        return redirect()
            ->route('instructor.quizzes.index', [$course->id, $section->id])
            ->with('success', 'Quiz berhasil diperbarui.');
    }

    public function destroy(Course $course, CourseSection $section, Quiz $quiz)
    {
        $this->authorizeCourseAndSection($course, $section);
        $this->ensureQuizBelongsToSection($section, $quiz);

        $quiz->delete();

        return redirect()
            ->route('instructor.quizzes.index', [$course->id, $section->id])
            ->with('success', 'Quiz berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | MANAGE QUESTIONS (PER QUIZ)
    |--------------------------------------------------------------------------
    */
    public function questions(Course $course, CourseSection $section, Quiz $quiz)
    {
        $this->authorizeCourseAndSection($course, $section);
        $this->ensureQuizBelongsToSection($section, $quiz);

        $questions = $quiz->questions()
            ->with('options')
            ->get();

        return view('instructor.quizzes.questions.index', [
            'course'    => $course,
            'section'   => $section,
            'quiz'      => $quiz,
            'questions' => $questions,
        ]);
    }

    public function questionCreate(Course $course, CourseSection $section, Quiz $quiz)
    {
        $this->authorizeCourseAndSection($course, $section);
        $this->ensureQuizBelongsToSection($section, $quiz);

        return view('instructor.quizzes.questions.create', [
            'course'  => $course,
            'section' => $section,
            'quiz'    => $quiz,
        ]);
    }

    public function questionStore(
        Request $request,
        Course $course,
        CourseSection $section,
        Quiz $quiz
    ) {
        $this->authorizeCourseAndSection($course, $section);
        $this->ensureQuizBelongsToSection($section, $quiz);

        $data = $request->validate([
            'question_text'   => ['required', 'string'],
            'options'         => ['required', 'array', 'min:2'],
            'options.*'       => ['required', 'string'],
            'correct_option'  => ['required', 'integer', 'min:0'],
        ]);

        // Simpan pertanyaan
        $question = QuizQuestion::create([
            'quiz_id'       => $quiz->id,
            'question_text' => $data['question_text'],
        ]);

        // Simpan opsi
        foreach ($data['options'] as $index => $text) {
            QuizOption::create([
                'question_id' => $question->id,
                'option_text' => $text,
                'is_correct'  => $index == $data['correct_option'],
            ]);
        }

        return redirect()
            ->route('instructor.quizzes.questions', [
                'course'  => $course->id,
                'section' => $section->id,
                'quiz'    => $quiz->id,
            ])
            ->with('success', 'Soal berhasil ditambahkan.');
    }
}
