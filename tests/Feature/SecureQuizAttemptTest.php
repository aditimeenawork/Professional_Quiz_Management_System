<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecureQuizAttemptTest extends TestCase
{
    use RefreshDatabase;

    public function test_starting_quiz_resumes_in_progress_attempt_without_resetting_timer(): void
    {
        $user = $this->actingAsStudent();
        $quiz = $this->publishedQuiz();

        $this->get("/user/quiz/{$quiz->id}/attempt")->assertOk();
        $attempt = QuizAttempt::where('quiz_id', $quiz->id)->where('user_id', $user->id)->firstOrFail();
        $originalExpiry = $attempt->expires_at->toDateTimeString();

        $this->get("/user/quiz/{$quiz->id}/attempt")->assertOk();
        $attempt->refresh();

        $this->assertSame(1, QuizAttempt::where('quiz_id', $quiz->id)->where('user_id', $user->id)->count());
        $this->assertSame(QuizAttempt::STATUS_IN_PROGRESS, $attempt->status);
        $this->assertSame($originalExpiry, $attempt->expires_at->toDateTimeString());
    }

    public function test_expired_attempt_cannot_be_submitted(): void
    {
        $user = $this->actingAsStudent();
        $quiz = $this->publishedQuiz();
        $question = $quiz->questions()->firstOrFail();

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $user->id,
            'user_identifier' => 'user:'.$user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'status' => QuizAttempt::STATUS_IN_PROGRESS,
            'score' => 0,
            'total_questions' => 1,
            'total_points' => 1,
            'started_at' => now()->subMinutes(5),
            'expires_at' => now()->subMinute(),
        ]);

        $this->post("/user/quiz/{$quiz->id}/attempt", [
            'attempt_id' => $attempt->id,
            'answers' => [$question->id => 0],
        ])
            ->assertRedirect('/user/quizzes')
            ->assertSessionHas('error', 'Time is up. Please start the quiz again.');

        $this->assertSame(QuizAttempt::STATUS_EXPIRED, $attempt->fresh()->status);
    }

    public function test_duplicate_submission_is_rejected(): void
    {
        $this->actingAsStudent();
        $quiz = $this->publishedQuiz();
        $question = $quiz->questions()->firstOrFail();

        $this->get("/user/quiz/{$quiz->id}/attempt")->assertOk();
        $attempt = QuizAttempt::firstOrFail();

        $payload = [
            'attempt_id' => $attempt->id,
            'answers' => [$question->id => 0],
        ];

        $this->post("/user/quiz/{$quiz->id}/attempt", $payload)
            ->assertRedirect("/user/attempts/{$attempt->id}");

        $this->post("/user/quiz/{$quiz->id}/attempt", $payload)
            ->assertRedirect('/user/quizzes')
            ->assertSessionHas('error', 'This quiz attempt is no longer active.');

        $this->assertSame(1, $attempt->answers()->count());
    }

    public function test_max_attempts_blocks_extra_submitted_attempts(): void
    {
        $user = $this->actingAsStudent();
        $quiz = $this->publishedQuiz(['max_attempts' => 1]);

        QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $user->id,
            'user_identifier' => 'user:'.$user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'status' => QuizAttempt::STATUS_SUBMITTED,
            'score' => 1,
            'total_questions' => 1,
            'total_points' => 1,
            'started_at' => now()->subMinutes(2),
            'submitted_at' => now()->subMinute(),
            'expires_at' => now()->addMinute(),
        ]);

        $this->get("/user/quiz/{$quiz->id}/attempt")
            ->assertRedirect('/user/profile')
            ->assertSessionHas('error', 'You have used all allowed attempts for this quiz.');
    }

    private function publishedQuiz(array $overrides = []): Quiz
    {
        $quiz = Quiz::create($overrides + [
            'quiz_title' => 'Secure Quiz',
            'quiz_description' => 'A secure quiz',
            'no_of_qsts' => 1,
            'time_allotted' => 5,
            'status' => 'published',
            'pass_percentage' => 50,
        ]);

        Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'Correct?',
            'question_type' => Question::TYPE_SINGLE_CHOICE,
            'points' => 1,
            'options' => [
                ['text' => 'Correct', 'image' => null],
                ['text' => 'Wrong', 'image' => null],
            ],
            'correct_answers' => [0],
        ]);

        return $quiz->fresh('questions');
    }
}
