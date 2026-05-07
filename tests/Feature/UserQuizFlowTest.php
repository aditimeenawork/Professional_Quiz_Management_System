<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserQuizFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_page_links_user_to_login_only(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('/user/login', false)
            ->assertSee('/admin/login', false)
            ->assertDontSee('/admin/dashboard', false)
            ->assertDontSee('/user/dashboard', false)
            ->assertDontSee('/user/signup', false)
            ->assertSee('Login as User');
    }

    public function test_public_home_does_not_show_dashboard_to_student_sessions(): void
    {
        $this->actingAsStudent([
            'name' => 'Learner',
            'email' => 'learner@example.com',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('/admin/dashboard', false)
            ->assertDontSee('/user/dashboard', false)
            ->assertSee('/user/quizzes', false)
            ->assertSee('/user/profile', false)
            ->assertDontSee('User Login')
            ->assertDontSee('Admin Login');
    }

    public function test_public_home_shows_admin_dashboard_only_for_admin_session(): void
    {
        $this->actingAsAdmin([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('/admin/dashboard', false)
            ->assertSee('Dashboard')
            ->assertDontSee('/user/dashboard', false);
    }

    public function test_user_login_and_signup_preview_redirect_to_quizzes(): void
    {
        $this->studentUser([
            'email' => 'learner@example.com',
            'password' => 'password',
        ]);

        $this->post('/user/login', [
            'email' => 'learner@example.com',
            'password' => 'password',
        ])
            ->assertRedirect('/user/dashboard')
            ->assertSessionHas('success', 'Welcome back. Choose a quiz to begin.');

        $this->post('/user/signup', [
            'name' => 'Learner',
            'email' => 'new-learner@example.com',
            'password' => 'password',
        ])
            ->assertRedirect('/user/dashboard')
            ->assertSessionHas('success', 'Account created. Choose a quiz to begin.');
    }

    public function test_user_can_see_published_quiz_attempt_with_timer_and_submit(): void
    {
        $this->actingAsStudent([
            'email' => 'learner@example.com',
            'name' => 'Learner',
        ]);

        $quiz = Quiz::create([
            'quiz_title' => 'Timed Quiz',
            'quiz_description' => 'A timed test quiz',
            'no_of_qsts' => 1,
            'time_allotted' => 1,
            'status' => 'published',
        ]);

        $question = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'Choose the correct answer',
            'question_type' => 'single_choice',
            'options' => [
                ['text' => 'Wrong', 'image' => null],
                ['text' => 'Correct', 'image' => null],
            ],
            'correct_answers' => [1],
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        ]);

        $this->get('/user/dashboard')
            ->assertOk()
            ->assertSee('User Dashboard')
            ->assertSee('Available Quizzes')
            ->assertSee('Timed Quiz')
            ->assertSee('1 Questions | 1 mins');

        $this->get("/user/quiz/{$quiz->id}/attempt")
            ->assertOk()
            ->assertSee('Time Remaining')
            ->assertSee('quiz-attempt-form')
            ->assertSee('attempt_id', false)
            ->assertSee('Choose the correct answer')
            ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ', false)
            ->assertDontSee('Open video');

        $attempt = QuizAttempt::where('quiz_id', $quiz->id)->firstOrFail();

        $this->post("/user/quiz/{$quiz->id}/attempt", [
            'attempt_id' => $attempt->id,
            'answers' => [
                $question->id => 1,
            ],
        ])
            ->assertRedirect("/user/attempts/{$attempt->id}");

        $this->get("/user/attempts/{$attempt->id}")
            ->assertOk()
            ->assertSee('Score')
            ->assertSee('1 / 1')
            ->assertSee('Passed')
            ->assertSee('Correct');

        $this->assertDatabaseHas('quiz_attempts', [
            'quiz_id' => $quiz->id,
            'user_id' => auth()->id(),
            'status' => QuizAttempt::STATUS_SUBMITTED,
            'score' => 1,
            'total_questions' => 1,
            'total_points' => 1,
        ]);

        $this->assertDatabaseHas('attempt_answers', [
            'quiz_attempt_id' => $attempt->id,
            'question_id' => $question->id,
            'is_correct' => true,
            'points_awarded' => 1,
        ]);
    }

    public function test_user_profile_lists_attempted_last_three_scores_and_unattempted_quizzes(): void
    {
        $user = $this->actingAsStudent([
            'name' => 'Learner',
            'email' => 'learner@example.com',
        ]);

        $attemptedQuiz = Quiz::create([
            'quiz_title' => 'Attempted Quiz',
            'quiz_description' => 'Already started',
            'no_of_qsts' => 1,
            'time_allotted' => 5,
            'status' => 'published',
        ]);

        $unattemptedQuiz = Quiz::create([
            'quiz_title' => 'Fresh Quiz',
            'quiz_description' => 'Ready for a first attempt',
            'no_of_qsts' => 2,
            'time_allotted' => 10,
            'status' => 'published',
        ]);

        foreach (['First fresh question', 'Second fresh question'] as $questionText) {
            Question::create([
                'quiz_id' => $unattemptedQuiz->id,
                'question_text' => $questionText,
                'question_type' => 'binary',
                'options' => [
                    ['text' => 'Yes', 'image' => null],
                    ['text' => 'No', 'image' => null],
                ],
                'correct_answers' => ['Yes'],
            ]);
        }

        foreach ([
            [4, now()->subDays(4)],
            [7, now()->subDays(3)],
            [8, now()->subDays(2)],
            [9, now()->subDay()],
        ] as [$score, $createdAt]) {
            QuizAttempt::forceCreate([
                'quiz_id' => $attemptedQuiz->id,
                'user_id' => $user->id,
                'user_identifier' => 'email:learner@example.com',
                'user_name' => 'Learner',
                'user_email' => 'learner@example.com',
                'status' => QuizAttempt::STATUS_SUBMITTED,
                'score' => $score,
                'total_questions' => 10,
                'total_points' => 10,
                'started_at' => $createdAt->copy()->subMinutes(5),
                'submitted_at' => $createdAt,
                'expires_at' => $createdAt->copy()->addMinutes(5),
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }

        $this->get('/user/profile')
            ->assertOk()
            ->assertSee('Learner')
            ->assertSee('Attempted Quiz')
            ->assertSee('Last 3 Attempt Scores')
            ->assertSee('9 / 10')
            ->assertSee('8 / 10')
            ->assertSee('7 / 10')
            ->assertDontSee('4 / 10')
            ->assertSee('/user/quiz/'.$attemptedQuiz->id.'/attempt', false)
            ->assertSee('Fresh Quiz')
            ->assertSee('2 Questions | 10 mins')
            ->assertSee('/user/quiz/'.$unattemptedQuiz->id.'/attempt', false);
    }
}
