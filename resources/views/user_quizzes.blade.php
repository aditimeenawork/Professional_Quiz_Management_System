@extends('layouts.user_dashboard')

@section('title', 'Available Quizzes')
@section('page_title', 'User Dashboard')
@section('page_subtitle', 'All published quizzes available to attempt.')

@section('content')
<div class="space-y-8">
    <section class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-indigo-400">Quiz Lobby</p>
            <h1 class="mt-2 text-3xl font-bold text-white">Available Quizzes</h1>
            <p class="mt-2 text-gray-400">Only published quizzes are shown here. Pick a card to begin.</p>
        </div>
    </section>

    @if($quizzes->count() > 0)
        <section class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($quizzes as $quiz)
                @php
                    $attemptsRemaining = $quiz->hasAttemptsRemainingFor(auth()->user());
                @endphp
                <article class="rounded-xl border border-gray-700 bg-gray-800/70 p-5 shadow-lg transition hover:border-indigo-500/70">
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <h2 class="text-lg font-semibold text-white">{{ $quiz->quiz_title }}</h2>
                            <p class="mt-2 text-sm text-gray-400">
                                {{ $quiz->questions_count }} Questions | {{ $quiz->time_allotted }} mins
                            </p>
                            <p class="mt-1 text-sm text-gray-400">
                                Pass mark: {{ $quiz->pass_percentage }}% | Attempts: {{ $quiz->max_attempts ?? 'Unlimited' }}
                            </p>
                        </div>

                        <span class="rounded-full bg-green-500/20 px-3 py-1 text-xs font-semibold text-green-400">Live</span>
                    </div>

                    @if(!empty($quiz->quiz_description))
                        <p class="mt-4 text-sm leading-6 text-gray-300 sm:min-h-12">{{ $quiz->quiz_description }}</p>
                    @endif

                    @if($attemptsRemaining)
                        <a href="/user/quiz/{{ $quiz->id }}/attempt"
                            class="mt-6 inline-flex w-full justify-center rounded-lg bg-indigo-500 px-4 py-3 font-semibold text-white hover:bg-indigo-400">
                            Start Quiz
                        </a>
                    @else
                        <span class="mt-6 inline-flex w-full justify-center rounded-lg border border-gray-700 px-4 py-3 font-semibold text-gray-400">
                            Attempts Used
                        </span>
                    @endif
                </article>
            @endforeach
        </section>
    @else
        <section class="rounded-xl border border-gray-700 bg-gray-800/70 p-10 text-center shadow-lg">
            <h2 class="text-xl font-semibold text-white">No quizzes available</h2>
            <p class="mt-2 text-gray-400">Published quizzes will appear here when an admin makes them live.</p>
        </section>
    @endif
</div>
@endsection
