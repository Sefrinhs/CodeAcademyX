<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentQuizController extends Controller
{
    /**
     * Student membuka quiz
     */
    public function take(Course $course, Quiz $quiz)
    {
        // Cek apakah user enroll course
        $isEnrolled = $course->enrollments()
            ->where('user_id', Auth::id())
            ->exists();

        if (! $isEnrolled) {
            return redirect()->route('courses.show', $course->id)
                ->with('error', 'Anda belum terdaftar di course ini.');
        }

        $questions = $quiz->questions()->with('answers')->get();

        return view('student.quizzes.take', compact('course', 'quiz', 'questions'));
    }

    /**
     * Submit quiz → hitung skor → simpan attempt
     */
    public function submit(Request $request, Course $course, Quiz $quiz)
    {
        $questions = $quiz->questions()->with('answers')->get();
        $answers = $request->input('answers', []);

        $total = $questions->count();
        $correct = 0;

        foreach ($questions as $question) {
            $selected = $answers[$question->id] ?? null;

            if ($selected) {
                $isCorrect = $question->answers()
                    ->where('id', $selected)
                    ->where('is_correct', true)
                    ->exists();

                if ($isCorrect) {
                    $correct++;
                }
            }
        }

        // Hitung skor %
        $score = $total > 0 ? round(($correct / $total) * 100) : 0;

        // Evaluate lulus atau gagal
        $status = $score >= $quiz->passing_score ? 'passed' : 'failed';

        // Simpan attempt
        $attempt = QuizAttempt::create([
            'quiz_id'         => $quiz->id,
            'user_id'         => Auth::id(),
            'score'           => $score,
            'status'          => $status,
            'total_correct'   => $correct,
            'total_questions' => $total,
        ]);

        // AUTO-COMPLETE LESSON IF PASSED
        if ($status === 'passed' && $quiz->lesson) {
            \App\Models\LessonProgress::updateOrCreate(
                [
                    'user_id'   => Auth::id(),
                    'course_id' => $course->id,
                    'lesson_id' => $quiz->lesson_id
                ],
                [
                    'is_completed' => true,
                    'completed_at' => now(),
                ]
            );

            // Cek apakah ini lesson terakhir untuk kasih sertifikat
            $totalLessons = $course->lessons()->count();
            $completedCount = \App\Models\LessonProgress::where('user_id', Auth::id())
                ->where('course_id', $course->id)
                ->where('is_completed', true)
                ->count();

            if ($completedCount >= $totalLessons && $totalLessons > 0) {
                \App\Models\Certificate::firstOrCreate(
                    [
                        'user_id'   => Auth::id(),
                        'course_id' => $course->id,
                    ],
                    [
                        'certificate_code' => 'CERT-' . strtoupper(uniqid()),
                        'issued_at'        => now(),
                    ]
                );
            }
        }

        return redirect()
            ->route('student.quizzes.result', [$course->id, $quiz->id, $attempt->id]);
    }

    /**
     * Halaman hasil quiz
     */
    public function result(Course $course, Quiz $quiz, QuizAttempt $attempt)
    {
        return view('student.quizzes.result', compact('course', 'quiz', 'attempt'));
    }
}
