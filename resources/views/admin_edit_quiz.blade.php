@extends('layouts.admin_dashboard')

@section('title', 'Edit Quiz')

@section('content')
<main class="flex justify-center px-4 py-6 sm:px-6">
    <div class="w-full max-w-3xl rounded-xl border border-gray-700 bg-gray-800/60 p-5 shadow-lg sm:p-8">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="min-w-0">
                <h1 class="text-2xl font-bold">Edit Quiz</h1>
                <p class="text-sm text-gray-400 mt-1">Update quiz availability, scoring, and attempt settings.</p>
            </div>

            <a href="/admin/quizzes" class="inline-flex w-full justify-center rounded-lg border border-gray-700 px-4 py-3 text-sm text-gray-300 hover:bg-gray-800 sm:w-auto sm:py-2">
                Back
            </a>
        </div>

        @if($errors->any())
            <div class="mb-6 rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-red-300">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="/admin/quiz/{{ $quiz->id }}/edit" method="post" class="space-y-6">
            @csrf
            @method('PATCH')

            <div>
                <label for="quiz_title" class="text-sm text-gray-300">Quiz Name</label>
                <input type="text" name="quiz_title" id="quiz_title" value="{{ old('quiz_title', $quiz->quiz_title) }}" required
                    class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>

            <div>
                <label for="quiz_description" class="text-sm text-gray-300">Quiz Description</label>
                <textarea rows="3" name="quiz_description" id="quiz_description"
                    class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('quiz_description', $quiz->quiz_description) }}</textarea>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label for="no_of_qsts" class="text-sm text-gray-300">Number of Questions</label>
                    <input type="number" min="1" name="no_of_qsts" id="no_of_qsts" value="{{ old('no_of_qsts', $quiz->no_of_qsts) }}" required
                        class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div>
                    <label for="time_allotted" class="text-sm text-gray-300">Time Limit (minutes)</label>
                    <input type="number" min="1" name="time_allotted" id="time_allotted" value="{{ old('time_allotted', $quiz->time_allotted) }}" required
                        class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label for="available_from" class="text-sm text-gray-300">Available From</label>
                    <input type="datetime-local" name="available_from" id="available_from"
                        value="{{ old('available_from', optional($quiz->available_from)->format('Y-m-d\\TH:i')) }}"
                        class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div>
                    <label for="available_until" class="text-sm text-gray-300">Available Until</label>
                    <input type="datetime-local" name="available_until" id="available_until"
                        value="{{ old('available_until', optional($quiz->available_until)->format('Y-m-d\\TH:i')) }}"
                        class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label for="pass_percentage" class="text-sm text-gray-300">Pass Percentage</label>
                    <input type="number" min="0" max="100" name="pass_percentage" id="pass_percentage"
                        value="{{ old('pass_percentage', $quiz->pass_percentage) }}"
                        class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div>
                    <label for="max_attempts" class="text-sm text-gray-300">Max Attempts</label>
                    <input type="number" min="1" name="max_attempts" id="max_attempts"
                        value="{{ old('max_attempts', $quiz->max_attempts) }}" placeholder="Unlimited"
                        class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-4 rounded-lg border border-gray-700 bg-gray-900 p-4">
                <label class="flex items-center gap-3 text-sm text-gray-300">
                    <input type="checkbox" name="randomize_questions" value="1" {{ old('randomize_questions', $quiz->randomize_questions) ? 'checked' : '' }} class="accent-indigo-500">
                    Randomize questions
                </label>

                <label class="flex items-center gap-3 text-sm text-gray-300">
                    <input type="checkbox" name="randomize_options" value="1" {{ old('randomize_options', $quiz->randomize_options) ? 'checked' : '' }} class="accent-indigo-500">
                    Randomize options
                </label>

                <label class="flex items-center gap-3 text-sm text-gray-300">
                    <input type="checkbox" name="review_enabled" value="1" {{ old('review_enabled', $quiz->review_enabled) ? 'checked' : '' }} class="accent-indigo-500">
                    Show review
                </label>
            </div>

            <div class="flex">
                <button type="submit" class="w-full rounded-lg bg-indigo-500 px-6 py-3 shadow hover:bg-indigo-400 sm:ml-auto sm:w-auto sm:py-2">
                    Save Settings
                </button>
            </div>
        </form>
    </div>
</main>
@endsection
