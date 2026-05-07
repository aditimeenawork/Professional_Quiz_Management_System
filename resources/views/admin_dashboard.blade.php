@extends('layouts.admin_dashboard')

@section('title','Admin Dashboard')

@section('content')
<main class="space-y-6 px-4 py-6 sm:px-6">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
        <div class="rounded-xl border border-gray-700 bg-gray-800/60 p-5 shadow-lg sm:p-6">
            <h2 class="text-gray-400">Total Quizzes</h2>
            <p class="text-3xl font-bold mt-2 text-indigo-400">{{ $stats['total_quizzes'] }}</p>
        </div>

        <div class="rounded-xl border border-gray-700 bg-gray-800/60 p-5 shadow-lg sm:p-6">
            <h2 class="text-gray-400">Students</h2>
            <p class="text-3xl font-bold mt-2 text-purple-400">{{ $stats['total_students'] }}</p>
        </div>

        <div class="rounded-xl border border-gray-700 bg-gray-800/60 p-5 shadow-lg sm:p-6">
            <h2 class="text-gray-400">Attempts Today</h2>
            <p class="text-3xl font-bold mt-2 text-pink-400">{{ $stats['attempts_today'] }}</p>
        </div>

        <div class="rounded-xl border border-gray-700 bg-gray-800/60 p-5 shadow-lg sm:p-6">
            <h2 class="text-gray-400">Average Score</h2>
            <p class="text-3xl font-bold mt-2 text-green-400">{{ $stats['average_score'] }}%</p>
        </div>

        <div class="rounded-xl border border-gray-700 bg-gray-800/60 p-5 shadow-lg sm:p-6">
            <h2 class="text-gray-400">Pass Rate</h2>
            <p class="text-3xl font-bold mt-2 text-sky-400">{{ $stats['pass_rate'] }}%</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        <section class="rounded-xl border border-gray-700 bg-gray-800/60 p-5 shadow-lg sm:p-6">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <h2 class="text-lg font-semibold">Recent Quizzes</h2>
                <a href="/admin/create_quiz" class="inline-flex w-full justify-center rounded-lg bg-indigo-500 px-4 py-2 shadow hover:bg-indigo-400 sm:w-auto">
                    + Create Quiz
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-[34rem] w-full border-collapse text-left">
                    <thead>
                        <tr class="text-gray-400 border-b border-gray-700">
                            <th class="py-3 pr-4">Title</th>
                            <th class="pr-4">Questions</th>
                            <th class="pr-4">Status</th>
                            <th>Attempts</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentQuizzes as $quiz)
                            <tr class="border-b border-gray-700 hover:bg-gray-700/30 transition">
                                <td class="py-3 pr-4">
                                    <a href="/admin/quiz/{{ $quiz->id }}/results" class="text-indigo-300 hover:underline">
                                        {{ $quiz->quiz_title }}
                                    </a>
                                </td>
                                <td class="pr-4">{{ $quiz->questions_count }}</td>
                                <td class="pr-4 {{ $quiz->status === 'published' ? 'text-green-400' : 'text-yellow-400' }}">{{ ucfirst($quiz->status) }}</td>
                                <td>{{ $quiz->attempts_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-gray-400">No quizzes created yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-xl border border-gray-700 bg-gray-800/60 p-5 shadow-lg sm:p-6">
            <h2 class="text-lg font-semibold mb-4">Recent Attempts</h2>

            <div class="space-y-3">
                @forelse($attempts as $attempt)
                    <div class="rounded-lg border border-gray-700 bg-gray-900 p-4">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <p class="font-semibold text-white">{{ $attempt->user?->name ?? $attempt->user_name }}</p>
                                <p class="text-sm text-gray-400">{{ $attempt->quiz?->quiz_title }}</p>
                            </div>
                            <div class="sm:text-right">
                                <p class="font-semibold text-white">{{ $attempt->percentage }}%</p>
                                <p class="text-xs {{ $attempt->passed ? 'text-green-400' : 'text-red-400' }}">{{ $attempt->passed ? 'Passed' : 'Failed' }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="rounded-lg border border-gray-700 bg-gray-900 p-6 text-center text-gray-400">No submitted attempts yet.</p>
                @endforelse
            </div>
        </section>
    </div>
</main>
@endsection
