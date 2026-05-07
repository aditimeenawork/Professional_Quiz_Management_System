@extends('layouts.admin_dashboard')

@section('title', 'Quiz Questions')

@section('content')
<main class="px-4 py-6 sm:px-6">
    <div class="max-w-7xl mx-auto space-y-6">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-white">Questions</h1>
                <p class="text-gray-400 mt-1">
                    Quiz:
                    <span class="text-indigo-400 font-semibold">{{ $quiz->quiz_title }}</span>
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="/admin/quiz/{{ $quiz->id }}/add_questions"
                    class="inline-flex items-center justify-center rounded-xl bg-indigo-500 px-5 py-3 text-sm font-semibold text-white shadow-lg hover:bg-indigo-400 transition">
                    + Add Question
                </a>

                <a href="/admin/quizzes"
                    class="inline-flex items-center justify-center rounded-xl border border-gray-600 px-5 py-3 text-sm font-semibold text-gray-300 hover:bg-gray-800 transition">
                    Back to Quizzes
                </a>
            </div>
        </div>

        <!-- Info Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="rounded-2xl border border-gray-700 bg-gray-800/60 backdrop-blur p-5 shadow-lg">
                <p class="text-sm text-gray-400">Quiz Title</p>
                <h2 class="mt-2 text-lg font-semibold text-white">{{ $quiz->quiz_title }}</h2>
            </div>

            <div class="rounded-2xl border border-gray-700 bg-gray-800/60 backdrop-blur p-5 shadow-lg">
                <p class="text-sm text-gray-400">Required Questions</p>
                <h2 class="mt-2 text-lg font-semibold text-indigo-400">{{ $quiz->no_of_qsts }}</h2>
            </div>

            <div class="rounded-2xl border border-gray-700 bg-gray-800/60 backdrop-blur p-5 shadow-lg">
                <p class="text-sm text-gray-400">Questions Added</p>
                <h2 class="mt-2 text-lg font-semibold text-green-400">{{ $questions->count() }}</h2>
            </div>
        </div>

        <!-- Quiz Description -->
        @if(!empty($quiz->quiz_description))
            <div class="rounded-2xl border border-gray-700 bg-gray-800/60 backdrop-blur p-5 shadow-lg">
                <h3 class="text-base font-semibold text-white mb-2">Quiz Description</h3>
                <p class="text-gray-300 leading-relaxed">{{ $quiz->quiz_description }}</p>
            </div>
        @endif

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="rounded-xl border border-green-500/30 bg-green-500/10 px-4 py-3 text-green-300">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-red-300">
                {{ session('error') }}
            </div>
        @endif

        <!-- Questions Section -->
        <div class="rounded-2xl border border-gray-700 bg-gray-800/60 backdrop-blur shadow-xl overflow-hidden">
            <div class="border-b border-gray-700 px-5 py-4 sm:px-6">
                <h2 class="text-xl font-semibold text-white">All Questions</h2>
                <p class="text-sm text-gray-400 mt-1">Manage, edit, or delete questions for this quiz.</p>
            </div>

            @if($questions->count() > 0)

                <!-- Desktop Table -->
                <div class="hidden lg:block overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-900/70 border-b border-gray-700">
                            <tr>
                                <th class="px-6 py-4 text-sm font-semibold text-gray-300">#</th>
                                <th class="px-6 py-4 text-sm font-semibold text-gray-300">Question</th>
                                <th class="px-6 py-4 text-sm font-semibold text-gray-300">Type</th>
                                <th class="px-6 py-4 text-sm font-semibold text-gray-300">Media</th>
                                <th class="px-6 py-4 text-sm font-semibold text-gray-300 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @foreach($questions as $index => $question)
                                <tr class="hover:bg-gray-900/40 transition">
                                    <td class="px-6 py-5 text-gray-300 font-medium">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-6 py-5">
                                        <div class="max-w-2xl">
                                            <p class="text-white font-medium leading-relaxed">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($question->question_text), 120) }}
                                            </p>

                                            @if($question->options)
                                                <p class="text-xs text-gray-400 mt-2">
                                                    Options: {{ count($question->options) }} | Points: {{ $question->points }}
                                                </p>
                                            @else
                                                <p class="text-xs text-gray-400 mt-2">
                                                    Points: {{ $question->points }}
                                                </p>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="px-6 py-5">
                                        <span class="inline-flex rounded-full border border-indigo-500/30 bg-indigo-500/10 px-3 py-1 text-xs font-semibold text-indigo-300">
                                            {{ $question->type_label }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-5">
                                        @if($question->media_path || $question->video_url)
                                            <span class="inline-flex rounded-full border border-green-500/30 bg-green-500/10 px-3 py-1 text-xs font-semibold text-green-300">
                                                Available
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full border border-gray-600 bg-gray-700/40 px-3 py-1 text-xs font-semibold text-gray-300">
                                                None
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-5">
                                        <div class="flex items-center justify-end gap-3">
                                            <a href="/admin/question/{{ $question->id }}/edit"
                                                class="rounded-lg bg-yellow-500 px-4 py-2 text-sm font-semibold text-white hover:bg-yellow-400 transition">
                                                Edit
                                            </a>

                                            <form action="/admin/question/{{ $question->id }}/delete" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this question?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="rounded-lg bg-red-500 px-4 py-2 text-sm font-semibold text-white hover:bg-red-400 transition">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Cards -->
                <div class="lg:hidden divide-y divide-gray-700">
                    @foreach($questions as $index => $question)
                        <div class="space-y-4 p-5">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0">
                                    <p class="text-sm text-gray-400">Question {{ $index + 1 }}</p>
                                    <h3 class="text-white font-semibold mt-1 leading-relaxed">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($question->question_text), 150) }}
                                    </h3>
                                </div>

                                <span class="shrink-0 inline-flex rounded-full border border-indigo-500/30 bg-indigo-500/10 px-3 py-1 text-xs font-semibold text-indigo-300">
                                    {{ $question->type_label }}
                                </span>
                            </div>

                            <div class="flex flex-wrap gap-2 text-xs">
                                @if($question->options)
                                    <span class="rounded-full border border-gray-600 bg-gray-700/50 px-3 py-1 text-gray-300">
                                        Options: {{ count($question->options) }}
                                    </span>
                                @endif

                                <span class="rounded-full border border-gray-600 bg-gray-700/50 px-3 py-1 text-gray-300">
                                    Points: {{ $question->points }}
                                </span>

                                @if($question->media_path || $question->video_url)
                                    <span class="rounded-full border border-green-500/30 bg-green-500/10 px-3 py-1 text-green-300">
                                        Media Available
                                    </span>
                                @else
                                    <span class="rounded-full border border-gray-600 bg-gray-700/50 px-3 py-1 text-gray-300">
                                        No Media
                                    </span>
                                @endif
                            </div>

                            <div class="flex flex-wrap gap-3 pt-1">
                                <a href="/admin/question/{{ $question->id }}/edit"
                                    class="rounded-lg bg-yellow-500 px-4 py-2 text-sm font-semibold text-white hover:bg-yellow-400 transition">
                                    Edit
                                </a>

                                <form action="/admin/question/{{ $question->id }}/delete" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this question?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="rounded-lg bg-red-500 px-4 py-2 text-sm font-semibold text-white hover:bg-red-400 transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

            @else
                <div class="px-6 py-16 text-center">
                    <div class="mx-auto max-w-md">
                        <h3 class="text-xl font-semibold text-white">No questions added yet</h3>
                        <p class="mt-2 text-gray-400">
                            This quiz does not have any questions right now. Start by adding the first question.
                        </p>

                        <a href="/admin/quiz/{{ $quiz->id }}/add_questions"
                            class="mt-6 inline-flex items-center justify-center rounded-xl bg-indigo-500 px-5 py-3 text-sm font-semibold text-white shadow-lg hover:bg-indigo-400 transition">
                            + Add First Question
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</main>
@endsection
