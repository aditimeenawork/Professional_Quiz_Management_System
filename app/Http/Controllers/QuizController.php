<?php

namespace App\Http\Controllers;

use App\Models\AttemptAnswer;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function create_quiz(Request $request)
    {
        $validated = $this->validateQuizRequest($request);
        $validated['pass_percentage'] = $validated['pass_percentage'] ?? 50;

        $quiz = Quiz::create($validated + [
            'status' => 'draft',
            'randomize_questions' => $request->boolean('randomize_questions'),
            'randomize_options' => $request->boolean('randomize_options'),
            'review_enabled' => $request->boolean('review_enabled', true),
        ]);

        return redirect()->route('admin.quiz.questions.create', $quiz)
            ->with('success', 'Quiz created successfully. Now add questions.');
    }

    public function get_quizzes()
    {
        $quizzes = Quiz::withCount(['questions', 'attempts'])->latest()->get();

        return view('admin_quizzes', compact('quizzes'));
    }

    public function edit_quiz($quiz_id)
    {
        $quiz = Quiz::findOrFail($quiz_id);

        return view('admin_edit_quiz', compact('quiz'));
    }

    public function update_quiz(Request $request, $quiz_id)
    {
        $quiz = Quiz::findOrFail($quiz_id);
        $validated = $this->validateQuizRequest($request);
        $validated['pass_percentage'] = $validated['pass_percentage'] ?? 50;

        $quiz->update($validated + [
            'randomize_questions' => $request->boolean('randomize_questions'),
            'randomize_options' => $request->boolean('randomize_options'),
            'review_enabled' => $request->boolean('review_enabled'),
        ]);

        return redirect()->route('admin.quizzes')->with('success', 'Quiz settings updated successfully.');
    }

    public function update_status(Request $request, $quiz_id)
    {
        $request->validate([
            'status' => 'required|in:draft,published',
        ]);

        $quiz = Quiz::with('questions')->withCount('questions')->findOrFail($quiz_id);

        if ($request->status === 'published') {
            $readinessErrors = $quiz->readinessErrors();

            if (! empty($readinessErrors)) {
                return redirect()->route('admin.quizzes')
                    ->with('error', 'Cannot publish "'.$quiz->quiz_title.'". '.implode(' ', $readinessErrors));
            }
        }

        $quiz->status = $request->status;
        $quiz->save();

        $message = $quiz->status === 'published'
            ? 'Quiz published successfully.'
            : 'Quiz moved to draft successfully.';

        return redirect()->route('admin.quizzes')->with('success', $message);
    }

    public function user_quizzes()
    {
        $quizzes = Quiz::visibleToStudents()
            ->withCount('questions')
            ->latest()
            ->get();

        return view('user_quizzes', compact('quizzes'));
    }

    public function user_profile()
    {
        $user = Auth::user();

        $attempts = QuizAttempt::with('quiz')
            ->where('user_id', $user->id)
            ->where('status', QuizAttempt::STATUS_SUBMITTED)
            ->latest('submitted_at')
            ->get();

        $attemptedQuizzes = $attempts
            ->whereNotNull('quiz')
            ->groupBy('quiz_id')
            ->map(function ($quizAttempts) {
                $bestAttempt = $quizAttempts->sortByDesc('score')->first();

                return (object) [
                    'quiz' => $quizAttempts->first()->quiz,
                    'last_attempts' => $quizAttempts->take(3),
                    'attempt_count' => $quizAttempts->count(),
                    'best_attempt' => $bestAttempt,
                    'latest_attempt' => $quizAttempts->first(),
                ];
            })
            ->values();

        $attemptedQuizIds = $attemptedQuizzes
            ->pluck('quiz.id')
            ->filter()
            ->values();

        $unattemptedQuizzes = Quiz::visibleToStudents()
            ->withCount('questions')
            ->whereNotIn('id', $attemptedQuizIds)
            ->latest()
            ->get();

        $profile = [
            'name' => $user->name,
            'email' => $user->email,
        ];

        return view('user_profile', compact('profile', 'attemptedQuizzes', 'unattemptedQuizzes'));
    }

    public function attempt_quiz($quiz_id)
    {
        $user = Auth::user();
        $quiz = Quiz::visibleToStudents()->with('questions')->findOrFail($quiz_id);

        $this->expireStaleAttempts($quiz, $user);

        if (! $quiz->hasAttemptsRemainingFor($user)) {
            return redirect()->route('user.profile')->with('error', 'You have used all allowed attempts for this quiz.');
        }

        $attempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->where('status', QuizAttempt::STATUS_IN_PROGRESS)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (! $attempt) {
            $attempt = $this->createAttempt($quiz, $user);
        }

        $quiz->setRelation('questions', $this->prepareAttemptQuestions($quiz, $attempt));
        $durationSeconds = max(0, $attempt->expires_at->getTimestamp() - now()->timestamp);

        return view('user_attempt_quiz', compact('quiz', 'attempt', 'durationSeconds'));
    }

    public function submit_quiz(Request $request, $quiz_id)
    {
        $user = Auth::user();
        $quiz = Quiz::visibleToStudents()->with('questions')->findOrFail($quiz_id);

        $attempt = QuizAttempt::where('id', $request->input('attempt_id'))
            ->where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->first();

        if (! $attempt || $attempt->status !== QuizAttempt::STATUS_IN_PROGRESS) {
            return redirect()->route('user.quizzes')->with('error', 'This quiz attempt is no longer active.');
        }

        if ($attempt->expires_at && $attempt->expires_at->isPast()) {
            $attempt->update(['status' => QuizAttempt::STATUS_EXPIRED]);

            return redirect()->route('user.quizzes')->with('error', 'Time is up. Please start the quiz again.');
        }

        $answers = $request->input('answers', []);
        $score = 0;
        $totalPoints = 0;

        $attempt->answers()->delete();

        foreach ($quiz->questions as $question) {
            $pointsPossible = max(1, (int) $question->points);
            $totalPoints += $pointsPossible;
            $userAnswer = $answers[$question->id] ?? null;
            [$isCorrect, $submittedPayload] = $this->scoreAnswer($question, $userAnswer);
            $pointsAwarded = $isCorrect ? $pointsPossible : 0;
            $score += $pointsAwarded;

            AttemptAnswer::create([
                'quiz_attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'question_text' => $question->question_text,
                'question_type' => $question->question_type,
                'options_snapshot' => $question->options,
                'correct_answers_snapshot' => $question->correct_answers,
                'submitted_answer' => $submittedPayload,
                'is_correct' => $isCorrect,
                'points_awarded' => $pointsAwarded,
                'points_possible' => $pointsPossible,
            ]);
        }

        $attempt->update([
            'status' => QuizAttempt::STATUS_SUBMITTED,
            'score' => $score,
            'total_questions' => $quiz->questions->count(),
            'total_points' => $totalPoints,
            'submitted_at' => now(),
        ]);

        return redirect()->route('user.attempts.show', $attempt)
            ->with('success', 'Attempt submitted successfully.');
    }

    public function show_attempt_result(QuizAttempt $attempt)
    {
        if ($attempt->user_id !== Auth::id()) {
            abort(403);
        }

        if ($attempt->status !== QuizAttempt::STATUS_SUBMITTED) {
            return redirect()->route('user.quizzes')->with('error', 'This attempt has not been submitted.');
        }

        $attempt->load('quiz', 'answers');

        return view('user_attempt_result', compact('attempt'));
    }

    public function quiz_results($quiz_id)
    {
        $quiz = Quiz::with('attempts.user')->findOrFail($quiz_id);
        $attempts = $quiz->attempts()
            ->with('user', 'quiz')
            ->where('status', QuizAttempt::STATUS_SUBMITTED)
            ->latest('submitted_at')
            ->get();

        $stats = [
            'attempts' => $attempts->count(),
            'average_score' => $attempts->count() ? round($attempts->avg('percentage'), 2) : 0,
            'pass_rate' => $attempts->count() ? round($attempts->filter->passed->count() / $attempts->count() * 100, 2) : 0,
        ];

        return view('admin_quiz_results', compact('quiz', 'attempts', 'stats'));
    }

    public function export_quiz_results($quiz_id)
    {
        $quiz = Quiz::findOrFail($quiz_id);
        $attempts = $quiz->attempts()
            ->with('user', 'quiz')
            ->where('status', QuizAttempt::STATUS_SUBMITTED)
            ->latest('submitted_at')
            ->get();

        return response()->streamDownload(function () use ($attempts) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Student', 'Email', 'Score', 'Total Points', 'Percentage', 'Passed', 'Submitted At']);

            foreach ($attempts as $attempt) {
                fputcsv($handle, [
                    $attempt->user?->name ?? $attempt->user_name,
                    $attempt->user?->email ?? $attempt->user_email,
                    $attempt->score,
                    $attempt->total_points,
                    $attempt->percentage,
                    $attempt->passed ? 'Yes' : 'No',
                    optional($attempt->submitted_at)->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        }, 'quiz-'.$quiz->id.'-results.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function delete_quiz($quiz_id)
    {
        $quiz = Quiz::with('questions')->findOrFail($quiz_id);

        foreach ($quiz->questions as $question) {
            $question->deleteStoredMedia();
        }

        $quiz->questions()->delete();
        $quiz->delete();

        return redirect()->route('admin.quizzes')->with('success', 'Quiz deleted successfully.');
    }

    private function validateQuizRequest(Request $request): array
    {
        return $request->validate([
            'quiz_title' => 'required|string|max:200',
            'quiz_description' => 'nullable|string',
            'no_of_qsts' => 'required|integer|min:1',
            'time_allotted' => 'required|integer|min:1',
            'available_from' => 'nullable|date',
            'available_until' => 'nullable|date|after_or_equal:available_from',
            'pass_percentage' => 'nullable|integer|min:0|max:100',
            'max_attempts' => 'nullable|integer|min:1',
        ]);
    }

    private function expireStaleAttempts(Quiz $quiz, $user): void
    {
        QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->where('status', QuizAttempt::STATUS_IN_PROGRESS)
            ->where('expires_at', '<=', now())
            ->update(['status' => QuizAttempt::STATUS_EXPIRED]);
    }

    private function createAttempt(Quiz $quiz, $user): QuizAttempt
    {
        $questionOrder = $quiz->questions->pluck('id')->values()->all();

        if ($quiz->randomize_questions) {
            shuffle($questionOrder);
        }

        $optionOrders = [];
        foreach ($quiz->questions as $question) {
            $options = $question->options ?? [];
            $order = array_keys($options);

            if ($quiz->randomize_options && in_array($question->question_type, [Question::TYPE_BINARY, Question::TYPE_SINGLE_CHOICE, Question::TYPE_MULTIPLE_CHOICE], true)) {
                shuffle($order);
            }

            $optionOrders[$question->id] = $order;
        }

        return QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $user->id,
            'user_identifier' => 'user:'.$user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'status' => QuizAttempt::STATUS_IN_PROGRESS,
            'score' => 0,
            'total_questions' => $quiz->questions->count(),
            'total_points' => $quiz->questions->sum(fn (Question $question) => max(1, (int) $question->points)),
            'started_at' => now(),
            'expires_at' => now()->addMinutes($quiz->time_allotted),
            'question_order' => $questionOrder,
            'option_orders' => $optionOrders,
        ]);
    }

    private function prepareAttemptQuestions(Quiz $quiz, QuizAttempt $attempt)
    {
        $questionsById = $quiz->questions->keyBy('id');
        $orderedIds = collect($attempt->question_order ?: $questionsById->keys()->all());
        $remainingIds = $questionsById->keys()->diff($orderedIds);

        return $orderedIds
            ->merge($remainingIds)
            ->map(fn ($questionId) => $questionsById->get((int) $questionId))
            ->filter()
            ->map(function (Question $question) use ($attempt) {
                $options = $question->options ?? [];
                $optionOrder = $attempt->option_orders[$question->id] ?? array_keys($options);
                $displayOptions = [];

                foreach ($optionOrder as $optionIndex) {
                    if (array_key_exists((int) $optionIndex, $options)) {
                        $displayOptions[] = [
                            'index' => (int) $optionIndex,
                            'text' => $options[(int) $optionIndex]['text'] ?? '',
                            'image' => $options[(int) $optionIndex]['image'] ?? null,
                        ];
                    }
                }

                $question->setAttribute('display_options', $displayOptions);

                return $question;
            })
            ->values();
    }

    private function scoreAnswer(Question $question, mixed $userAnswer): array
    {
        $correctAnswers = $question->correct_answers ?? [];
        $options = $question->options ?? [];

        if ($question->question_type === Question::TYPE_BINARY || $question->question_type === Question::TYPE_SINGLE_CHOICE) {
            $selectedIndex = is_null($userAnswer) ? null : (int) $userAnswer;
            $selectedOption = is_null($selectedIndex) ? null : ($options[$selectedIndex]['text'] ?? null);
            $isCorrect = $question->question_type === Question::TYPE_BINARY
                ? in_array($selectedOption, $correctAnswers, true)
                : (string) $selectedIndex === (string) ($correctAnswers[0] ?? '');

            return [$isCorrect, [
                'indexes' => is_null($selectedIndex) ? [] : [$selectedIndex],
                'labels' => $selectedOption ? [$selectedOption] : [],
            ]];
        }

        if ($question->question_type === Question::TYPE_MULTIPLE_CHOICE) {
            $selectedIndexes = array_map('intval', (array) $userAnswer);
            $selectedAnswers = array_map('strval', $selectedIndexes);
            $expectedAnswers = array_map('strval', $correctAnswers);
            sort($selectedAnswers);
            sort($expectedAnswers);

            return [$selectedAnswers === $expectedAnswers, [
                'indexes' => $selectedIndexes,
                'labels' => collect($selectedIndexes)
                    ->map(fn ($index) => $options[$index]['text'] ?? null)
                    ->filter()
                    ->values()
                    ->all(),
            ]];
        }

        if ($question->question_type === Question::TYPE_NUMBER_INPUT) {
            $answer = trim((string) $userAnswer);

            return [$answer === trim((string) ($correctAnswers[0] ?? '')), [
                'labels' => $answer === '' ? [] : [$answer],
            ]];
        }

        $answer = trim((string) $userAnswer);

        return [strtolower($answer) === strtolower(trim((string) ($correctAnswers[0] ?? ''))), [
            'labels' => $answer === '' ? [] : [$answer],
        ]];
    }
}
