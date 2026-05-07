@extends('layouts.user_dashboard')

@section('title', 'User Profile')
@section('page_title', 'User Profile')
@section('page_subtitle', 'Review your quiz history and continue with quizzes you have not tried yet.')

@section('content')
<div class="space-y-8">
    <section class="flex flex-col gap-5 rounded-xl border border-gray-700 bg-gray-800/70 p-6 shadow-lg md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-indigo-400">Profile</p>
            <h1 class="mt-2 text-3xl font-bold text-white">{{ $profile['name'] }}</h1>
            <p class="mt-2 text-gray-400">
                {{ $profile['email'] ?? 'Guest session' }}
            </p>
        </div>

        <div class="grid w-full grid-cols-2 gap-4 text-center md:w-auto md:min-w-72">
            <div class="rounded-lg border border-gray-700 bg-gray-900 px-4 py-3">
                <p class="text-sm text-gray-400">Attempted</p>
                <p class="mt-1 text-2xl font-bold text-white">{{ $attemptedQuizzes->count() }}</p>
            </div>

            <div class="rounded-lg border border-gray-700 bg-gray-900 px-4 py-3">
                <p class="text-sm text-gray-400">Not Attempted</p>
                <p class="mt-1 text-2xl font-bold text-white">{{ $unattemptedQuizzes->count() }}</p>
            </div>
        </div>
    </section>

    <section class="space-y-4">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-indigo-400">Attempted Quizzes</p>
            <h2 class="mt-2 text-2xl font-bold text-white">Recent Scores</h2>
        </div>

        @forelse($attemptedQuizzes as $attemptedQuiz)
            <article class="rounded-xl border border-gray-700 bg-gray-800/70 p-6 shadow-lg">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                    <div class="max-w-3xl min-w-0">
                        <div class="flex flex-wrap items-center gap-3">
                            <h3 class="text-xl font-semibold text-white">{{ $attemptedQuiz->quiz->quiz_title }}</h3>
                            <span class="rounded-full bg-green-500/20 px-3 py-1 text-xs font-semibold text-green-400">
                                {{ $attemptedQuiz->attempt_count }} {{ $attemptedQuiz->attempt_count === 1 ? 'attempt' : 'attempts' }}
                            </span>
                        </div>

                        @if(!empty($attemptedQuiz->quiz->quiz_description))
                            <p class="mt-3 text-sm leading-6 text-gray-300">{{ $attemptedQuiz->quiz->quiz_description }}</p>
                        @endif

                        <p class="mt-3 text-sm text-gray-400">
                            Best score: <span class="font-semibold text-white">{{ $attemptedQuiz->best_attempt->score }} / {{ $attemptedQuiz->best_attempt->total_points }}</span>
                        </p>
                    </div>

                    @if($attemptedQuiz->quiz->status === 'published')
                        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                            <a href="/user/attempts/{{ $attemptedQuiz->latest_attempt->id }}"
                                class="inline-flex w-full justify-center rounded-lg border border-gray-700 px-5 py-3 font-semibold text-gray-300 hover:bg-gray-800 sm:w-auto">
                                View Latest Result
                            </a>

                            @if($attemptedQuiz->quiz->hasAttemptsRemainingFor(auth()->user()))
                                <a href="/user/quiz/{{ $attemptedQuiz->quiz->id }}/attempt"
                                    class="inline-flex w-full justify-center rounded-lg bg-indigo-500 px-5 py-3 font-semibold text-white hover:bg-indigo-400 sm:w-auto">
                                    Reattempt
                                </a>
                            @else
                                <span class="inline-flex w-full justify-center rounded-lg border border-gray-700 px-5 py-3 font-semibold text-gray-400 sm:w-auto">
                                    Attempts Used
                                </span>
                            @endif
                        </div>
                    @else
                        <span class="inline-flex justify-center rounded-lg border border-gray-700 px-5 py-3 font-semibold text-gray-400">
                            Unavailable
                        </span>
                    @endif
                </div>

                <div class="mt-5 border-t border-gray-700 pt-5">
                    <p class="text-sm font-semibold text-gray-300">Last 3 Attempt Scores</p>
                    <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach($attemptedQuiz->last_attempts as $attempt)
                            <a href="/user/attempts/{{ $attempt->id }}" class="rounded-lg border border-gray-700 bg-gray-900 px-4 py-3 hover:border-indigo-500">
                                <p class="text-lg font-bold text-white">{{ $attempt->score }} / {{ $attempt->total_points }}</p>
                                <p class="mt-1 text-xs {{ $attempt->passed ? 'text-green-400' : 'text-red-400' }}">{{ $attempt->percentage }}% | {{ $attempt->passed ? 'Passed' : 'Failed' }}</p>
                                <p class="mt-1 text-xs text-gray-400">{{ $attempt->created_at->format('M d, Y h:i A') }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-xl border border-gray-700 bg-gray-800/70 p-8 text-center shadow-lg">
                <h3 class="text-xl font-semibold text-white">No attempts yet</h3>
                <p class="mt-2 text-gray-400">Start a published quiz to build your score history.</p>
                <a href="/user/quizzes" class="mt-5 inline-flex rounded-lg bg-indigo-500 px-5 py-3 font-semibold text-white hover:bg-indigo-400">
                    Browse Quizzes
                </a>
            </div>
        @endforelse
    </section>

    <section class="space-y-4">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-indigo-400">Not Yet Attempted</p>
            <h2 class="mt-2 text-2xl font-bold text-white">Ready to Try</h2>
        </div>

        @if($unattemptedQuizzes->count() > 0)
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach($unattemptedQuizzes as $quiz)
                    <article class="rounded-xl border border-gray-700 bg-gray-800/70 p-5 shadow-lg transition hover:border-indigo-500/70">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <h3 class="text-lg font-semibold text-white">{{ $quiz->quiz_title }}</h3>
                        <p class="mt-2 text-sm text-gray-400">
                            {{ $quiz->questions_count }} Questions | {{ $quiz->time_allotted }} mins
                        </p>
                        <p class="mt-1 text-sm text-gray-400">
                            Pass mark: {{ $quiz->pass_percentage }}% | Attempts: {{ $quiz->max_attempts ?? 'Unlimited' }}
                        </p>
                    </div>

                            <span class="rounded-full bg-indigo-500/20 px-3 py-1 text-xs font-semibold text-indigo-300">New</span>
                        </div>

                        @if(!empty($quiz->quiz_description))
                            <p class="mt-4 text-sm leading-6 text-gray-300 sm:min-h-12">{{ $quiz->quiz_description }}</p>
                        @endif

                        <a href="/user/quiz/{{ $quiz->id }}/attempt"
                            class="mt-6 inline-flex w-full justify-center rounded-lg bg-green-500 px-4 py-3 font-semibold text-white hover:bg-green-400">
                            Attempt
                        </a>
                    </article>
                @endforeach
            </div>
        @else
            <div class="rounded-xl border border-gray-700 bg-gray-800/70 p-8 text-center shadow-lg">
                <h3 class="text-xl font-semibold text-white">All published quizzes attempted</h3>
                <p class="mt-2 text-gray-400">Reattempt a quiz whenever you want a fresh score.</p>
            </div>
        @endif
    </section>
</div>
@endsection
