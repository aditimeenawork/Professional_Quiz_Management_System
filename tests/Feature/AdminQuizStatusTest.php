<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminQuizStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_quiz_is_created_as_draft(): void
    {
        $this->actingAsAdmin();

        $this->post('/admin/create_quiz', [
            'quiz_title' => 'Draft Quiz',
            'quiz_description' => 'A test quiz',
            'no_of_qsts' => 1,
            'time_allotted' => 10,
        ])->assertRedirect();

        $this->assertDatabaseHas('quizzes', [
            'quiz_title' => 'Draft Quiz',
            'status' => 'draft',
        ]);
    }

    public function test_admin_quizzes_page_shows_status_and_question_count(): void
    {
        $this->actingAsAdmin();

        $quiz = Quiz::create([
            'quiz_title' => 'Visible Status Quiz',
            'quiz_description' => 'A test quiz',
            'no_of_qsts' => 2,
            'time_allotted' => 10,
            'status' => 'draft',
        ]);

        Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'Question text',
            'question_type' => 'binary',
            'options' => [
                ['text' => 'Yes', 'image' => null],
                ['text' => 'No', 'image' => null],
            ],
            'correct_answers' => ['Yes'],
        ]);

        $this->get('/admin/quizzes')
            ->assertOk()
            ->assertSee('Visible Status Quiz')
            ->assertSee('Draft')
            ->assertSee('1 / 2 Questions')
            ->assertSee('Add 1 more question(s) before publishing.');
    }

    public function test_incomplete_quiz_cannot_be_published(): void
    {
        $this->actingAsAdmin();

        $quiz = Quiz::create([
            'quiz_title' => 'Incomplete Quiz',
            'quiz_description' => 'A test quiz',
            'no_of_qsts' => 2,
            'time_allotted' => 10,
            'status' => 'draft',
        ]);

        $this->patch("/admin/quiz/{$quiz->id}/status", [
            'status' => 'published',
        ])
            ->assertRedirect('/admin/quizzes')
            ->assertSessionHas('error', 'Cannot publish "Incomplete Quiz". Add all required questions (0/2 added).');

        $this->assertSame('draft', $quiz->fresh()->status);
    }

    public function test_complete_quiz_can_be_published_and_moved_back_to_draft(): void
    {
        $this->actingAsAdmin();

        $quiz = Quiz::create([
            'quiz_title' => 'Complete Quiz',
            'quiz_description' => 'A test quiz',
            'no_of_qsts' => 1,
            'time_allotted' => 10,
            'status' => 'draft',
        ]);

        Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'Question text',
            'question_type' => 'binary',
            'options' => [
                ['text' => 'Yes', 'image' => null],
                ['text' => 'No', 'image' => null],
            ],
            'correct_answers' => ['Yes'],
        ]);

        $this->patch("/admin/quiz/{$quiz->id}/status", [
            'status' => 'published',
        ])
            ->assertRedirect('/admin/quizzes')
            ->assertSessionHas('success', 'Quiz published successfully.');

        $this->assertSame('published', $quiz->fresh()->status);

        $this->patch("/admin/quiz/{$quiz->id}/status", [
            'status' => 'draft',
        ])
            ->assertRedirect('/admin/quizzes')
            ->assertSessionHas('success', 'Quiz moved to draft successfully.');

        $this->assertSame('draft', $quiz->fresh()->status);
    }

    public function test_users_only_see_and_attempt_published_quizzes(): void
    {
        $this->actingAsStudent();

        $draftQuiz = Quiz::create([
            'quiz_title' => 'Draft Quiz',
            'quiz_description' => 'A test quiz',
            'no_of_qsts' => 1,
            'time_allotted' => 10,
            'status' => 'draft',
        ]);

        $publishedQuiz = Quiz::create([
            'quiz_title' => 'Published Quiz',
            'quiz_description' => 'A test quiz',
            'no_of_qsts' => 1,
            'time_allotted' => 10,
            'status' => 'published',
        ]);

        Question::create([
            'quiz_id' => $publishedQuiz->id,
            'question_text' => 'Question text',
            'question_type' => 'binary',
            'options' => [
                ['text' => 'Yes', 'image' => null],
                ['text' => 'No', 'image' => null],
            ],
            'correct_answers' => ['Yes'],
        ]);

        $this->get('/user/quizzes')
            ->assertOk()
            ->assertSee('Published Quiz')
            ->assertDontSee('Draft Quiz');

        $this->get("/user/quiz/{$publishedQuiz->id}/attempt")
            ->assertOk()
            ->assertSee('Published Quiz');

        $attempt = \App\Models\QuizAttempt::where('quiz_id', $publishedQuiz->id)->firstOrFail();

        $this->post("/user/quiz/{$publishedQuiz->id}/attempt", [
            'attempt_id' => $attempt->id,
            'answers' => [
                $publishedQuiz->questions()->first()->id => 0,
            ],
        ])
            ->assertRedirect("/user/attempts/{$attempt->id}");

        $this->get("/user/quiz/{$draftQuiz->id}/attempt")
            ->assertNotFound();

        $this->post("/user/quiz/{$draftQuiz->id}/attempt")
            ->assertNotFound();
    }
}
