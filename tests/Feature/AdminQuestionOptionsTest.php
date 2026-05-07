<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminQuestionOptionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_single_choice_question_saves_only_single_choice_options(): void
    {
        $this->actingAsAdmin();

        $quiz = Quiz::create([
            'quiz_title' => 'Sample Quiz',
            'quiz_description' => 'A test quiz',
            'no_of_qsts' => 5,
            'time_allotted' => 30,
        ]);

        $this->post("/admin/quiz/{$quiz->id}/add_questions", [
            'question_text' => 'Which options should save?',
            'question_type' => 'single_choice',
            'single_option_text' => ['Alpha', 'Beta', 'Gamma'],
            'multiple_option_text' => ['Hidden Multiple 1', 'Hidden Multiple 2'],
            'option_text' => ['Yes', 'No'],
            'single_correct' => 1,
        ])->assertRedirect("/admin/quiz/{$quiz->id}/add_questions");

        $question = Question::firstOrFail();

        $this->assertSame([
            ['text' => 'Alpha', 'image' => null],
            ['text' => 'Beta', 'image' => null],
            ['text' => 'Gamma', 'image' => null],
        ], $question->options);
        $this->assertSame([1], $question->correct_answers);
    }

    public function test_multiple_choice_question_saves_only_multiple_choice_options(): void
    {
        $this->actingAsAdmin();

        $quiz = Quiz::create([
            'quiz_title' => 'Sample Quiz',
            'quiz_description' => 'A test quiz',
            'no_of_qsts' => 5,
            'time_allotted' => 30,
        ]);

        $this->post("/admin/quiz/{$quiz->id}/add_questions", [
            'question_text' => 'Which options should save?',
            'question_type' => 'multiple_choice',
            'single_option_text' => ['Hidden Single 1', 'Hidden Single 2'],
            'multiple_option_text' => ['Alpha', 'Beta', 'Gamma'],
            'option_text' => ['Yes', 'No'],
            'multiple_correct' => [0, 2],
        ])->assertRedirect("/admin/quiz/{$quiz->id}/add_questions");

        $question = Question::firstOrFail();

        $this->assertSame([
            ['text' => 'Alpha', 'image' => null],
            ['text' => 'Beta', 'image' => null],
            ['text' => 'Gamma', 'image' => null],
        ], $question->options);
        $this->assertSame([0, 2], $question->correct_answers);
    }

    public function test_single_choice_question_update_saves_only_single_choice_options(): void
    {
        $this->actingAsAdmin();

        $quiz = Quiz::create([
            'quiz_title' => 'Sample Quiz',
            'quiz_description' => 'A test quiz',
            'no_of_qsts' => 5,
            'time_allotted' => 30,
        ]);

        $question = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'Old question text',
            'question_type' => 'single_choice',
            'options' => [
                ['text' => 'Old Alpha', 'image' => 'option_images/old-alpha.png'],
                ['text' => 'Old Beta', 'image' => null],
            ],
            'correct_answers' => [0],
        ]);

        $this->post("/admin/question/{$question->id}/edit", [
            'question_text' => 'Updated question text',
            'question_type' => 'single_choice',
            'single_option_text' => ['Alpha', 'Beta', 'Gamma'],
            'single_existing_option_image' => ['option_images/old-alpha.png', '', ''],
            'multiple_option_text' => ['Hidden Multiple 1', 'Hidden Multiple 2'],
            'option_text' => ['Yes', 'No'],
            'single_correct' => 2,
        ])->assertRedirect("/admin/quiz/{$quiz->id}/questions");

        $question->refresh();

        $this->assertSame([
            ['text' => 'Alpha', 'image' => 'option_images/old-alpha.png'],
            ['text' => 'Beta', 'image' => null],
            ['text' => 'Gamma', 'image' => null],
        ], $question->options);
        $this->assertSame([2], $question->correct_answers);
    }

    public function test_multiple_choice_question_update_saves_only_multiple_choice_options(): void
    {
        $this->actingAsAdmin();

        $quiz = Quiz::create([
            'quiz_title' => 'Sample Quiz',
            'quiz_description' => 'A test quiz',
            'no_of_qsts' => 5,
            'time_allotted' => 30,
        ]);

        $question = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'Old question text',
            'question_type' => 'multiple_choice',
            'options' => [
                ['text' => 'Old Alpha', 'image' => null],
                ['text' => 'Old Beta', 'image' => null],
            ],
            'correct_answers' => [0],
        ]);

        $this->post("/admin/question/{$question->id}/edit", [
            'question_text' => 'Updated question text',
            'question_type' => 'multiple_choice',
            'single_option_text' => ['Hidden Single 1', 'Hidden Single 2'],
            'multiple_option_text' => ['Alpha', 'Beta', 'Gamma'],
            'multiple_existing_option_image' => ['', '', ''],
            'option_text' => ['Yes', 'No'],
            'multiple_correct' => [0, 2],
        ])->assertRedirect("/admin/quiz/{$quiz->id}/questions");

        $question->refresh();

        $this->assertSame([
            ['text' => 'Alpha', 'image' => null],
            ['text' => 'Beta', 'image' => null],
            ['text' => 'Gamma', 'image' => null],
        ], $question->options);
        $this->assertSame([0, 2], $question->correct_answers);
    }

    public function test_edit_question_page_loads_option_controls(): void
    {
        $this->actingAsAdmin();

        $quiz = Quiz::create([
            'quiz_title' => 'Sample Quiz',
            'quiz_description' => 'A test quiz',
            'no_of_qsts' => 5,
            'time_allotted' => 30,
        ]);

        $question = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'Old question text',
            'question_type' => 'single_choice',
            'options' => [
                ['text' => 'Old Alpha', 'image' => null],
                ['text' => 'Old Beta', 'image' => null],
            ],
            'correct_answers' => [0],
        ]);

        $this->get("/admin/question/{$question->id}/edit")
            ->assertOk()
            ->assertSee('+ Add Option')
            ->assertSee('single_option_text[]', false)
            ->assertSee('multiple_option_text[]', false);
    }
}
