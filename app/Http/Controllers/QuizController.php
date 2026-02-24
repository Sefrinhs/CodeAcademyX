<?php

namespace App\Http\Controllers;

use App\Models\CourseLesson;   // SESUAIKAN nama model lesson
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    /**
     * Tampilkan quiz untuk suatu lesson.
     */
    public function show(CourseLesson $lesson)
    {
        $quiz = Quiz::with(['questions.options'])
            ->where('lesson_id', $lesson->id)
            ->firstOrFail(); // asumsi 1 quiz per lesson

        return view('quizzes.take', [
            'lesson' => $lesson,
            'quiz'   => $quiz,
        ]);
    }

    /**
     * Proses jawaban student & hitung nilai.
     */
    public function submit(Request $request, CourseLesson $lesson)
    {
        $quiz = Quiz::with('questions.options')
            ->where('lesson_id', $lesson->id)
            ->firstOrFail();

        $data = $request->validate([
            'answers'   => ['required', 'array'],
            'answers.*' => ['nullable', 'integer'], // id option
        ]);

        $answers = $data['answers'];

        $totalQuestions = $quiz->questions->count();
        $correct = 0;

        foreach ($quiz->questions as $question) {
            $selectedOptionId = $answers[$question->id] ?? null;

            if (! $selectedOptionId) {
                continue;
            }

            $option = $question->options->firstWhere('id', $selectedOptionId);

            if ($option && $option->is_correct) {
                $correct++;
            }
        }

        $score = $totalQuestions > 0
            ? round(($correct / $totalQuestions) * 100)
            : 0;

        QuizAttempt::create([
            'quiz_id'         => $quiz->id,
            'user_id'         => Auth::id(),
            'score'           => $score,
            'total_correct'   => $correct,
            'total_questions' => $totalQuestions,
        ]);

        return back()->with('quiz_result', [
            'score'         => $score,
            'correct'       => $correct,
            'total'         => $totalQuestions,
            'lesson_id'     => $lesson->id,
            'quiz_id'       => $quiz->id,
        ]);
    }
}
