<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseLesson;
use App\Models\CourseSection;
use App\Models\Enrollment;
use App\Models\PartnershipRequest;
use App\Models\Quiz;
use App\Models\QuizOption;
use App\Models\QuizQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CoreFlowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_instructor_and_student_quiz_flow_works_end_to_end(): void
    {
        $instructor = User::factory()->create(['role' => 'instructor']);
        $student = User::factory()->create(['role' => 'student']);

        $course = Course::factory()->create([
            'instructor_id' => $instructor->id,
            'status' => 'published',
        ]);

        $section = CourseSection::create([
            'course_id' => $course->id,
            'title' => 'Section 1',
            'sort_order' => 1,
        ]);

        $lesson = CourseLesson::create([
            'course_id' => $course->id,
            'course_section_id' => $section->id,
            'title' => 'Lesson 1',
            'type' => 'text',
            'content' => 'Materi',
            'duration' => 10,
            'is_free' => true,
            'status' => 'published',
            'sort_order' => 1,
        ]);

        // Instructor creates and edits a quiz
        $this->actingAs($instructor)
            ->get(route('instructor.quizzes.create', [$course, $section]))
            ->assertOk();

        $this->actingAs($instructor)
            ->post(route('instructor.quizzes.store', [$course, $section]), [
                'lesson_id' => $lesson->id,
                'title' => 'Quiz Awal',
                'time_limit' => 15,
                'passing_score' => 70,
            ])
            ->assertRedirect(route('instructor.quizzes.index', [$course, $section]));

        $quiz = Quiz::firstOrFail();

        $this->actingAs($instructor)
            ->get(route('instructor.quizzes.edit', [$course, $section, $quiz]))
            ->assertOk();

        $this->actingAs($instructor)
            ->put(route('instructor.quizzes.update', [$course, $section, $quiz]), [
                'lesson_id' => $lesson->id,
                'title' => 'Quiz Revisi',
                'time_limit' => 20,
                'passing_score' => 80,
            ])
            ->assertRedirect(route('instructor.quizzes.index', [$course, $section]));

        // Add question + options
        $question = QuizQuestion::create([
            'quiz_id' => $quiz->id,
            'question_text' => '2 + 2 = ?',
        ]);

        $optWrong = QuizOption::create([
            'question_id' => $question->id,
            'option_text' => '3',
            'is_correct' => false,
            'position' => 1,
        ]);

        $optRight = QuizOption::create([
            'question_id' => $question->id,
            'option_text' => '4',
            'is_correct' => true,
            'position' => 2,
        ]);

        // Enroll student and take quiz
        Enrollment::create([
            'user_id' => $student->id,
            'course_id' => $course->id,
            'status' => 'active',
        ]);

        $this->actingAs($student)
            ->get(route('quizzes.take', [$course, $quiz]))
            ->assertOk()
            ->assertSee('Quiz Revisi')
            ->assertSee('4');

        $submitResponse = $this->actingAs($student)
            ->post(route('quizzes.submit', [$course, $quiz]), [
                'answers' => [$question->id => $optRight->id],
            ]);

        $attempt = $quiz->attempts()->firstOrFail();
        $submitResponse->assertRedirect(route('quizzes.result', [$course, $quiz, $attempt]));

        $this->actingAs($student)
            ->get(route('quizzes.result', [$course, $quiz, $attempt]))
            ->assertOk()
            ->assertSee('100%')
            ->assertSee('PASSED');

        $this->assertDatabaseHas('certificates', [
            'user_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }

    public function test_partnership_crud_and_views_work(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'superadmin']);

        $this->actingAs($user)->get(route('partnerships.index'))->assertOk();
        $this->actingAs($user)->get(route('partnerships.create'))->assertOk();

        $this->actingAs($user)->post(route('partnerships.store'), [
            'applicant_name' => 'Budi',
            'company' => 'PT Maju',
            'contact' => 'budi@example.com',
            'partnership_type' => 'training',
            'status' => 'pending',
            'notes' => 'Proposal kerjasama',
        ])->assertRedirect(route('partnerships.index'));

        $partnership = PartnershipRequest::firstOrFail();

        $this->actingAs($user)->get(route('partnerships.show', $partnership))->assertOk();
        $this->actingAs($user)->get(route('partnerships.edit', $partnership))->assertOk();
    }
}
