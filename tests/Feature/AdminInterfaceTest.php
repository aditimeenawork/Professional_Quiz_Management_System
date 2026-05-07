<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminInterfaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_uses_public_header_navigation(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Quiz System')
            ->assertSee('Home')
            ->assertSee('User Login')
            ->assertSee('Admin Login');
    }

    public function test_admin_login_creates_session_that_can_access_dashboard(): void
    {
        $this->adminUser([
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $this->post('/admin/login', [
            'admin_userid' => 'admin@example.com',
            'admin_password' => 'password',
        ])->assertRedirect('/admin/dashboard');

        $this->get('/')
            ->assertOk()
            ->assertSee('/admin/dashboard', false);

        $this->get('/admin/dashboard')->assertOk();
    }

    public function test_admin_users_page_lists_registered_users(): void
    {
        $this->actingAsAdmin();
        $student = $this->studentUser([
            'name' => 'Learner One',
            'email' => 'learner1@example.com',
        ]);

        $this->get('/admin/users')
            ->assertOk()
            ->assertSee('Users')
            ->assertSee('Learner One')
            ->assertSee('learner1@example.com')
            ->assertSee('Student');
    }

    public function test_user_quiz_list_shows_case_insensitive_published_quizzes_only(): void
    {
        $this->actingAsStudent();

        $publishedQuiz = Quiz::create([
            'quiz_title' => 'Visible Published Quiz',
            'quiz_description' => 'Should be visible',
            'no_of_qsts' => 1,
            'time_allotted' => 5,
            'status' => 'Published',
        ]);

        $draftQuiz = Quiz::create([
            'quiz_title' => 'Hidden Draft Quiz',
            'quiz_description' => 'Should stay hidden',
            'no_of_qsts' => 1,
            'time_allotted' => 5,
            'status' => 'draft',
        ]);

        foreach ([$publishedQuiz, $draftQuiz] as $quiz) {
            Question::create([
                'quiz_id' => $quiz->id,
                'question_text' => 'Question',
                'question_type' => 'binary',
                'points' => 1,
                'options' => [
                    ['text' => 'Yes', 'image' => null],
                    ['text' => 'No', 'image' => null],
                ],
                'correct_answers' => ['Yes'],
            ]);
        }

        $this->get('/user/quizzes')
            ->assertOk()
            ->assertSee('Visible Published Quiz')
            ->assertDontSee('Hidden Draft Quiz');
    }
}
