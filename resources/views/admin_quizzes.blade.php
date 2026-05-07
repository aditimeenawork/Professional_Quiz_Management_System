@extends('layouts.admin_dashboard')

@section('title','Quizzes')
@section('content')
    <main class="space-y-6 px-4 py-6 sm:px-6">

    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold">Quizzes</h1>
            <p class="text-gray-400 text-sm">Manage all your quizzes here</p>
        </div>

        <a href="/admin/create_quiz" class="inline-flex w-full justify-center rounded-lg bg-linear-to-r from-indigo-500 to-purple-500 px-5 py-3 shadow hover:opacity-90 sm:w-auto sm:py-2">
            + Create Quiz
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-green-500/30 bg-green-500/10 px-4 py-3 text-green-300">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-red-300">
            {{ session('error') }}
        </div>
    @endif

    <!-- Quiz Cards -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
    @foreach ($quizzes as $quiz)
        <!-- Card -->
        <div class="rounded-xl border border-gray-700 bg-gray-800/60 p-5 shadow-lg transition hover:scale-[1.02]">


            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <h2 class="text-lg font-semibold text-white">{{ $quiz->quiz_title }}</h2>
                @if($quiz->status === 'published')
                    <span class="inline-flex w-fit rounded-full bg-green-500/20 px-3 py-1 text-xs text-green-400">Published</span>
                @else
                    <span class="inline-flex w-fit rounded-full bg-yellow-500/20 px-3 py-1 text-xs text-yellow-400">Draft</span>
                @endif
            </div>

            <p class="text-gray-400 text-sm mt-2">
                {{ $quiz->questions_count }} / {{ $quiz->no_of_qsts }} Questions | {{ $quiz->time_allotted }} mins
            </p>

            <p class="text-gray-400 text-sm mt-1">
                Pass: {{ $quiz->pass_percentage }}% | Attempts: {{ $quiz->max_attempts ?? 'Unlimited' }} | Results: {{ $quiz->attempts_count }}
            </p>

            <div class="mt-4 flex flex-wrap gap-x-4 gap-y-2 text-sm">
                <form action="/admin/quiz/{{ $quiz->id }}/status" method="POST">
                    @csrf
                    @method('PATCH')
                    @if($quiz->status === 'published')
                        <input type="hidden" name="status" value="draft">
                        <button type="submit" class="text-yellow-400 hover:underline">Move to Draft</button>
                    @else
                        <input type="hidden" name="status" value="published">
                        <button
                            type="submit"
                            class="text-green-400 hover:underline"
                            title="{{ $quiz->questions_count < $quiz->no_of_qsts ? 'Add all required questions before publishing' : '' }}"
                        >
                            Publish
                        </button>
                    @endif
                </form>
                <a href="/admin/quiz/{{ $quiz->id }}/edit" class="text-yellow-400 hover:underline">Edit Quiz</a>
                <a href="/admin/quiz/{{ $quiz->id }}/add_questions" class="text-indigo-400 hover:underline">Add Questions</a>
                <a href="/admin/quiz/{{ $quiz->id }}/questions" class="text-indigo-400 hover:underline">View Questions</a>
                <a href="/admin/quiz/{{ $quiz->id }}/results" class="text-sky-400 hover:underline">Results</a>
                <form action="/admin/quiz/{{ $quiz->id }}/delete" method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this quiz and all its questions?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-400 hover:underline">Delete</button>
                </form>
            </div>

            @if($quiz->status !== 'published' && $quiz->questions_count < $quiz->no_of_qsts)
                <p class="text-xs text-yellow-400 mt-3">
                    Add {{ $quiz->no_of_qsts - $quiz->questions_count }} more question(s) before publishing.
                </p>
            @endif

        </div>
    @endforeach

    </div>

    </main>
@endsection
