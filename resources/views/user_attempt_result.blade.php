@extends('layouts.user_dashboard')

@section('title', 'Quiz Result')
@section('page_title', 'Quiz Result')
@section('page_subtitle', 'Review your score and submitted answers.')

@section('content')
<div class="space-y-8">
    <section class="rounded-xl border border-gray-700 bg-gray-800/70 p-6 shadow-lg">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
            <div class="min-w-0">
                <p class="text-sm font-semibold uppercase tracking-wide text-indigo-400">Submitted</p>
                <h1 class="mt-2 text-3xl font-bold text-white">{{ $attempt->quiz->quiz_title }}</h1>
                <p class="mt-2 text-gray-400">
                    Submitted at {{ $attempt->submitted_at->format('M d, Y h:i A') }}
                </p>
            </div>

            <div class="grid w-full grid-cols-2 gap-3 text-center lg:w-auto lg:min-w-96">
                <div class="rounded-lg border border-gray-700 bg-gray-900 px-4 py-3">
                    <p class="text-sm text-gray-400">Score</p>
                    <p class="mt-1 text-2xl font-bold text-white">{{ $attempt->score }} / {{ $attempt->total_points }}</p>
                </div>
                <div class="rounded-lg border border-gray-700 bg-gray-900 px-4 py-3">
                    <p class="text-sm text-gray-400">Percentage</p>
                    <p class="mt-1 text-2xl font-bold text-white">{{ $attempt->percentage }}%</p>
                </div>
                <div class="rounded-lg border border-gray-700 bg-gray-900 px-4 py-3">
                    <p class="text-sm text-gray-400">Result</p>
                    <p class="mt-1 text-2xl font-bold {{ $attempt->passed ? 'text-green-400' : 'text-red-400' }}">
                        {{ $attempt->passed ? 'Passed' : 'Failed' }}
                    </p>
                </div>
                <div class="rounded-lg border border-gray-700 bg-gray-900 px-4 py-3">
                    <p class="text-sm text-gray-400">Time Taken</p>
                    <p class="mt-1 text-2xl font-bold text-white">{{ gmdate('i:s', $attempt->time_taken_seconds) }}</p>
                </div>
            </div>
        </div>
    </section>

    @if($attempt->quiz->review_enabled)
        <section class="space-y-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-indigo-400">Answer Review</p>
                <h2 class="mt-2 text-2xl font-bold text-white">Submitted Answers</h2>
            </div>

            @foreach($attempt->answers as $index => $answer)
                @php
                    $submittedLabels = $answer->submitted_answer['labels'] ?? [];
                    $correctLabels = collect($answer->correct_answers_snapshot ?? [])->map(function ($correct) use ($answer) {
                        if (in_array($answer->question_type, ['single_choice', 'multiple_choice'], true)) {
                            return $answer->options_snapshot[(int) $correct]['text'] ?? $correct;
                        }

                        return $correct;
                    })->values()->all();
                @endphp

                <article class="rounded-xl border {{ $answer->is_correct ? 'border-green-500/30' : 'border-red-500/30' }} bg-gray-800/70 p-6 shadow-lg">
                    <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold {{ $answer->is_correct ? 'text-green-400' : 'text-red-400' }}">
                                Question {{ $index + 1 }} | {{ $answer->is_correct ? 'Correct' : 'Incorrect' }}
                            </p>
                            <h3 class="mt-2 text-lg font-semibold text-white">{{ $answer->question_text }}</h3>
                        </div>

                        <span class="rounded-full border border-gray-700 bg-gray-900 px-3 py-1 text-sm text-gray-300">
                            {{ $answer->points_awarded }} / {{ $answer->points_possible }} points
                        </span>
                    </div>

                    <div class="mt-5 grid gap-4 md:grid-cols-2">
                        <div class="rounded-lg border border-gray-700 bg-gray-900 p-4">
                            <p class="text-sm text-gray-400">Your answer</p>
                            <p class="mt-2 font-semibold text-white">{{ ! empty($submittedLabels) ? implode(', ', $submittedLabels) : 'Not answered' }}</p>
                        </div>

                        <div class="rounded-lg border border-gray-700 bg-gray-900 p-4">
                            <p class="text-sm text-gray-400">Correct answer</p>
                            <p class="mt-2 font-semibold text-white">{{ ! empty($correctLabels) ? implode(', ', $correctLabels) : 'Not configured' }}</p>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>
    @endif

    <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap">
        <a href="/user/profile" class="inline-flex w-full justify-center rounded-lg bg-indigo-500 px-5 py-3 font-semibold text-white hover:bg-indigo-400 sm:w-auto">
            View Profile
        </a>
        <a href="/user/quizzes" class="inline-flex w-full justify-center rounded-lg border border-gray-700 px-5 py-3 font-semibold text-gray-300 hover:bg-gray-800 sm:w-auto">
            Back to Quizzes
        </a>
    </div>
</div>
@endsection
