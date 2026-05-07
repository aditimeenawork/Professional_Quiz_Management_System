<?php

namespace Tests\Feature;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReportingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_and_quiz_results_use_real_attempt_data(): void
    {
        $this->actingAsAdmin();
        $student = $this->studentUser(['name' => 'Ada Learner', 'email' => 'ada@example.com']);

        $quiz = Quiz::create([
            'quiz_title' => 'Reporting Quiz',
            'quiz_description' => 'Reports',
            'no_of_qsts' => 1,
            'time_allotted' => 5,
            'status' => 'published',
            'pass_percentage' => 50,
        ]);

        QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $student->id,
            'user_identifier' => 'user:'.$student->id,
            'user_name' => $student->name,
            'user_email' => $student->email,
            'status' => QuizAttempt::STATUS_SUBMITTED,
            'score' => 8,
            'total_questions' => 1,
            'total_points' => 10,
            'started_at' => now()->subMinutes(3),
            'submitted_at' => now()->subMinute(),
            'expires_at' => now()->addMinutes(2),
        ]);

        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Reporting Quiz')
            ->assertSee('80%')
            ->assertSee('Ada Learner');

        $this->get("/admin/quiz/{$quiz->id}/results")
            ->assertOk()
            ->assertSee('Reporting Quiz Results')
            ->assertSee('8 / 10')
            ->assertSee('Passed');

        $response = $this->get("/admin/quiz/{$quiz->id}/results/export");
        $response->assertOk();
        $this->assertStringContainsString('Ada Learner', $response->streamedContent());
        $this->assertStringContainsString('80', $response->streamedContent());
    }
}
