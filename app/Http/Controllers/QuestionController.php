<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class QuestionController extends Controller
{
    public function create_questions($quiz_id)
    {
        $quiz = Quiz::findOrFail($quiz_id);
        $questionsAdded = $quiz->questions()->count();

        if ($questionsAdded >= $quiz->no_of_qsts) {
            return redirect()->route('admin.quizzes')->with('error', 'All questions for this quiz have already been added');
        }

        return view('admin_add_questions', compact('quiz', 'questionsAdded'));
    }

    public function store_questions(Request $request, $quiz_id)
    {
        $quiz = Quiz::findOrFail($quiz_id);

        $questionsAdded = $quiz->questions()->count();

        if ($questionsAdded >= $quiz->no_of_qsts) {
            return redirect()->route('admin.quizzes')->with('error', 'Question limit reached for this quiz.');
        }

        $validated = $this->validateQuestionRequest($request);

        $options = [];
        $correctAnswers = [];

        $questionType = $validated['question_type'];

        if ($questionType === Question::TYPE_BINARY) {
            $options = [
                ['text' => 'Yes', 'image' => null],
                ['text' => 'No', 'image' => null],
            ];
        } elseif (in_array($questionType, [Question::TYPE_SINGLE_CHOICE, Question::TYPE_MULTIPLE_CHOICE])) {
            $optionPrefix = $questionType === Question::TYPE_SINGLE_CHOICE ? 'single' : 'multiple';
            $optionTexts = $request->input("{$optionPrefix}_option_text", []);
            $optionImages = $request->file("{$optionPrefix}_option_image", []);

            foreach ($optionTexts as $index => $text) {
                $imagePath = null;

                if (isset($optionImages[$index]) && $optionImages[$index]) {
                    $imagePath = $optionImages[$index]->store('option_images', 'public');
                }

                $options[] = [
                    'text' => $text,
                    'image' => $imagePath,
                ];
            }
        }

        if ($questionType === Question::TYPE_BINARY) {
            $correctAnswers = [$request->binary_correct];
        }

        if ($questionType === Question::TYPE_SINGLE_CHOICE) {
            $correctAnswers = [$request->single_correct];
        }

        if ($questionType === Question::TYPE_MULTIPLE_CHOICE) {
            $correctAnswers = $request->multiple_correct ?? [];
        }

        if ($questionType === Question::TYPE_NUMBER_INPUT) {
            $correctAnswers = [$request->number_correct];
        }

        if ($questionType === Question::TYPE_TEXT_INPUT) {
            $correctAnswers = [$request->text_correct];
        }

        $questionImagePath = null;
        if ($request->hasFile('question_image')) {
            $questionImagePath = $request->file('question_image')->store('question_images', 'public');
        }

        Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => $validated['question_text'],
            'question_type' => $questionType,
            'points' => $validated['points'] ?? 1,
            'options' => ! empty($options) ? $options : null,
            'correct_answers' => ! empty($correctAnswers) ? $correctAnswers : null,
            'media_type' => $questionImagePath ? 'image' : null,
            'media_path' => $questionImagePath,
            'video_url' => $validated['video_url'] ?? null,
        ]);

        $updatedCount = $quiz->questions()->count();

        if ($updatedCount >= $quiz->no_of_qsts) {
            return redirect()->route('admin.quizzes')->with('success', 'All questions added successfully.');
        }

        return redirect()->route('admin.quiz.questions.create', $quiz)
            ->with('success', 'Question added successfully.');
    }

    public function get_questions($quiz_id)
    {
        $quiz = Quiz::findOrFail($quiz_id);
        $questions = $quiz->questions;

        return view('admin_show_questions', compact('quiz', 'questions'));
    }

    public function edit_question($question_id)
    {
        $question = Question::findOrFail($question_id);
        $quiz = $question->quiz;

        return view('admin_edit_question', compact('question', 'quiz'));
    }

    public function update_question(Request $request, $question_id)
    {
        $question = Question::findOrFail($question_id);

        $validated = $this->validateQuestionRequest($request);

        $questionType = $validated['question_type'];
        $options = null;
        $correctAnswers = null;
        $previousMediaPath = $question->media_path;
        $previousOptionImages = collect($question->options ?? [])
            ->pluck('image')
            ->filter()
            ->all();

        if ($questionType === Question::TYPE_BINARY) {
            $options = [
                ['text' => 'Yes', 'image' => null],
                ['text' => 'No', 'image' => null],
            ];
        } elseif (in_array($questionType, [Question::TYPE_SINGLE_CHOICE, Question::TYPE_MULTIPLE_CHOICE])) {
            $optionPrefix = $questionType === Question::TYPE_SINGLE_CHOICE ? 'single' : 'multiple';
            $optionTexts = $request->input("{$optionPrefix}_option_text", []);
            $optionImages = $request->file("{$optionPrefix}_option_image", []);
            $existingOptionImages = $request->input("{$optionPrefix}_existing_option_image", []);
            $preparedOptions = [];

            foreach ($optionTexts as $index => $text) {
                $imagePath = $existingOptionImages[$index] ?? null;

                if (isset($optionImages[$index]) && $optionImages[$index]) {
                    $imagePath = $optionImages[$index]->store('option_images', 'public');
                }

                $preparedOptions[] = [
                    'text' => $text,
                    'image' => $imagePath,
                ];
            }

            $options = $preparedOptions;
        }

        if ($questionType === Question::TYPE_BINARY) {
            $correctAnswers = [$request->binary_correct];
        } elseif ($questionType === Question::TYPE_SINGLE_CHOICE) {
            $correctAnswers = [$request->single_correct];
        } elseif ($questionType === Question::TYPE_MULTIPLE_CHOICE) {
            $correctAnswers = $request->multiple_correct ?? [];
        } elseif ($questionType === Question::TYPE_NUMBER_INPUT) {
            $correctAnswers = [$request->number_correct];
        } elseif ($questionType === Question::TYPE_TEXT_INPUT) {
            $correctAnswers = [$request->text_correct];
        }

        $questionImagePath = $question->media_path;

        if ($request->hasFile('question_image')) {
            $questionImagePath = $request->file('question_image')->store('question_images', 'public');
        }

        $question->question_text = $validated['question_text'];
        $question->question_type = $questionType;
        $question->points = $validated['points'] ?? 1;
        $question->options = $options;
        $question->correct_answers = $correctAnswers;
        $question->media_type = $questionImagePath ? 'image' : null;
        $question->media_path = $questionImagePath;
        $question->video_url = $validated['video_url'] ?? null;
        $question->save();

        $this->deleteReplacedMedia($previousMediaPath, $questionImagePath);
        $this->deleteUnusedOptionImages($previousOptionImages, $options ?? []);

        return redirect()->route('admin.quiz.questions', $question->quiz_id)
            ->with('success', 'Question updated successfully.');
    }

    public function delete_question($question_id)
    {
        $question = Question::findOrFail($question_id);
        $quiz_id = $question->quiz_id;

        $question->deleteStoredMedia();
        $question->delete();

        return redirect()->route('admin.quiz.questions', $quiz_id)
            ->with('success', 'Question deleted successfully.');
    }

    private function validateQuestionRequest(Request $request): array
    {
        $validated = $request->validate([
            'question_text' => 'required|string',
            'question_type' => ['required', Rule::in(Question::TYPES)],
            'points' => 'nullable|integer|min:1',
            'question_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'video_url' => 'nullable|url',
            'binary_correct' => 'required_if:question_type,'.Question::TYPE_BINARY.'|nullable|in:Yes,No',
            'single_option_text' => 'required_if:question_type,'.Question::TYPE_SINGLE_CHOICE.'|nullable|array|min:2',
            'single_option_text.*' => 'nullable|string',
            'single_correct' => 'required_if:question_type,'.Question::TYPE_SINGLE_CHOICE.'|nullable|integer|min:0',
            'multiple_option_text' => 'required_if:question_type,'.Question::TYPE_MULTIPLE_CHOICE.'|nullable|array|min:2',
            'multiple_option_text.*' => 'nullable|string',
            'multiple_correct' => 'required_if:question_type,'.Question::TYPE_MULTIPLE_CHOICE.'|nullable|array|min:1',
            'multiple_correct.*' => 'integer|min:0',
            'number_correct' => 'required_if:question_type,'.Question::TYPE_NUMBER_INPUT.'|nullable|numeric',
            'text_correct' => 'required_if:question_type,'.Question::TYPE_TEXT_INPUT.'|nullable|string',
        ]);

        $this->validateCorrectOptionIndexes($request, $validated);

        return $validated;
    }

    private function validateCorrectOptionIndexes(Request $request, array $validated): void
    {
        $questionType = $validated['question_type'];

        if (! in_array($questionType, [Question::TYPE_SINGLE_CHOICE, Question::TYPE_MULTIPLE_CHOICE], true)) {
            return;
        }

        $optionPrefix = $questionType === Question::TYPE_SINGLE_CHOICE ? 'single' : 'multiple';
        $optionTexts = $request->input("{$optionPrefix}_option_text", []);
        $optionCount = count($optionTexts);

        if ($optionCount < 2) {
            throw ValidationException::withMessages([
                "{$optionPrefix}_option_text" => 'Add at least two options.',
            ]);
        }

        $correctIndexes = $questionType === Question::TYPE_SINGLE_CHOICE
            ? [$request->input('single_correct')]
            : (array) $request->input('multiple_correct', []);

        foreach ($correctIndexes as $correctIndex) {
            if (! is_numeric($correctIndex) || (int) $correctIndex < 0 || (int) $correctIndex >= $optionCount) {
                throw ValidationException::withMessages([
                    "{$optionPrefix}_correct" => 'Select a correct answer from the available options.',
                ]);
            }
        }
    }

    private function deleteReplacedMedia(?string $oldPath, ?string $newPath): void
    {
        if ($oldPath && $newPath && $oldPath !== $newPath) {
            Storage::disk('public')->delete($oldPath);
        }
    }

    private function deleteUnusedOptionImages(array $previousImages, array $currentOptions): void
    {
        $currentImages = collect($currentOptions)
            ->pluck('image')
            ->filter()
            ->all();

        foreach (array_diff($previousImages, $currentImages) as $path) {
            Storage::disk('public')->delete($path);
        }
    }
}
