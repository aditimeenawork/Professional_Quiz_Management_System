@extends('layouts.admin_dashboard')

@section('title', 'Quiz Results')

@section('content')
<main class="space-y-6 px-4 py-6 sm:px-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
        <div>
            <a href="/admin/quizzes" class="text-sm font-semibold text-indigo-400 hover:text-indigo-300">Back to Quizzes</a>
            <h1 class="mt-3 text-3xl font-bold text-white">{{ $quiz->quiz_title }} Results</h1>
            <p class="mt-2 text-gray-400">Submitted attempts, pass rate, and exportable scores.</p>
        </div>

        <a href="/admin/quiz/{{ $quiz->id }}/results/export" class="inline-flex w-full justify-center rounded-lg bg-green-500 px-5 py-3 font-semibold text-white hover:bg-green-400 md:w-auto">
            Export CSV
        </a>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3 md:gap-6">
        <div class="rounded-xl border border-gray-700 bg-gray-800/70 p-6 shadow-lg">
            <p class="text-gray-400">Attempts</p>
            <p class="mt-2 text-3xl font-bold text-white">{{ $stats['attempts'] }}</p>
        </div>
        <div class="rounded-xl border border-gray-700 bg-gray-800/70 p-6 shadow-lg">
            <p class="text-gray-400">Average Score</p>
            <p class="mt-2 text-3xl font-bold text-white">{{ $stats['average_score'] }}%</p>
        </div>
        <div class="rounded-xl border border-gray-700 bg-gray-800/70 p-6 shadow-lg">
            <p class="text-gray-400">Pass Rate</p>
            <p class="mt-2 text-3xl font-bold text-white">{{ $stats['pass_rate'] }}%</p>
        </div>
    </div>

    <section class="rounded-xl border border-gray-700 bg-gray-800/70 shadow-lg overflow-hidden">
        <div class="border-b border-gray-700 px-6 py-4">
            <h2 class="text-xl font-semibold text-white">Submitted Attempts</h2>
        </div>

        <div class="hidden overflow-x-auto md:block">
            <table class="min-w-[48rem] w-full text-left">
                <thead class="bg-gray-900/70 text-gray-400">
                    <tr>
                        <th class="px-6 py-4">Student</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Score</th>
                        <th class="px-6 py-4">Percentage</th>
                        <th class="px-6 py-4">Result</th>
                        <th class="px-6 py-4">Submitted</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($attempts as $attempt)
                        <tr class="hover:bg-gray-900/40">
                            <td class="px-6 py-4 text-white">{{ $attempt->user?->name ?? $attempt->user_name }}</td>
                            <td class="px-6 py-4 text-gray-300">{{ $attempt->user?->email ?? $attempt->user_email }}</td>
                            <td class="px-6 py-4 text-gray-300">{{ $attempt->score }} / {{ $attempt->total_points }}</td>
                            <td class="px-6 py-4 text-gray-300">{{ $attempt->percentage }}%</td>
                            <td class="px-6 py-4 {{ $attempt->passed ? 'text-green-400' : 'text-red-400' }}">{{ $attempt->passed ? 'Passed' : 'Failed' }}</td>
                            <td class="px-6 py-4 text-gray-300">{{ $attempt->submitted_at->format('M d, Y h:i A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400">No submitted attempts yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="divide-y divide-gray-700 md:hidden">
            @forelse($attempts as $attempt)
                <article class="space-y-3 p-5">
                    <div class="flex flex-col gap-2">
                        <h3 class="font-semibold text-white">{{ $attempt->user?->name ?? $attempt->user_name }}</h3>
                        <p class="text-sm break-all text-gray-400">{{ $attempt->user?->email ?? $attempt->user_email }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div class="rounded-lg border border-gray-700 bg-gray-900 p-3">
                            <p class="text-gray-400">Score</p>
                            <p class="mt-1 font-semibold text-white">{{ $attempt->score }} / {{ $attempt->total_points }}</p>
                        </div>
                        <div class="rounded-lg border border-gray-700 bg-gray-900 p-3">
                            <p class="text-gray-400">Percentage</p>
                            <p class="mt-1 font-semibold text-white">{{ $attempt->percentage }}%</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 text-sm">
                        <span class="{{ $attempt->passed ? 'text-green-400' : 'text-red-400' }}">{{ $attempt->passed ? 'Passed' : 'Failed' }}</span>
                        <span class="text-gray-400">{{ $attempt->submitted_at->format('M d, Y h:i A') }}</span>
                    </div>
                </article>
            @empty
                <div class="px-6 py-12 text-center text-gray-400">No submitted attempts yet.</div>
            @endforelse
        </div>
    </section>
</main>
@endsection
