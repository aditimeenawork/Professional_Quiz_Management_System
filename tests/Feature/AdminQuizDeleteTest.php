<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminQuizDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_quiz_with_questions_and_media(): void
    {
        $this->actingAsAdmin();

        Storage::fake('public');

        Storage::disk('public')->put('question_images/question.png', 'fake question image');
        Storage::disk('public')->put('option_images/option.png', 'fake option image');

        $quiz = Quiz::create([
            'quiz_title' => 'Sample Quiz',
            'quiz_description' => 'A test quiz',
            'no_of_qsts' => 5,
            'time_allotted' => 30,
        ]);

        $question = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'Question with media',
            'question_type' => 'single_choice',
            'options' => [
                ['text' => 'Alpha', 'image' => 'option_images/option.png'],
                ['text' => 'Beta', 'image' => null],
            ],
            'correct_answers' => [0],
            'media_type' => 'image',
            'media_path' => 'question_images/question.png',
        ]);

        $this->delete("/admin/quiz/{$quiz->id}/delete")
            ->assertRedirect('/admin/quizzes')
            ->assertSessionHas('success', 'Quiz deleted successfully.');

        $this->assertDatabaseMissing('quizzes', ['id' => $quiz->id]);
        $this->assertDatabaseMissing('questions', ['id' => $question->id]);
        Storage::disk('public')->assertMissing('question_images/question.png');
        Storage::disk('public')->assertMissing('option_images/option.png');
    }
}
