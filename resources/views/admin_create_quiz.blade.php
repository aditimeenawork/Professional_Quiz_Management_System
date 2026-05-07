@extends('layouts.admin_dashboard')
@section('title', 'Create Quiz')
@section('content')
<main class="flex justify-center px-4 py-6 sm:px-6">

    <div class="w-full max-w-3xl rounded-xl border border-gray-700 bg-gray-800/60 p-5 shadow-lg sm:p-8">

        <h1 class="text-2xl font-bold mb-6">Create Quiz</h1>
        <p class="text-sm text-gray-400 mb-6">New quizzes are saved as drafts. Publish them from the quizzes page after adding all questions.</p>

        @if(session('error'))
            <div class="mb-6 rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-red-300">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-red-300">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.quiz.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Quiz Name -->
            <div>
                <label for="quiz_title" class="text-sm text-gray-300"  >Quiz Name</label>
                <input type="text" placeholder="Enter quiz name" name="quiz_title" id="quiz_title" value="{{ old('quiz_title') }}" required
                    class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>

            <!-- Quiz Description -->
            <div>
                <label for="quiz_description" class="text-sm text-gray-300">Quiz Description</label>
                <textarea rows="3" placeholder="Enter quiz description"  name="quiz_description" id="quiz_description"
                    class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('quiz_description') }}</textarea>
            </div>

            <!-- Number of Questions -->
            <div>
                <label for="no_of_qsts" class="text-sm text-gray-300">Number of Questions</label>
                <input type="number" placeholder="e.g. 10" name="no_of_qsts" id="no_of_qsts" value="{{ old('no_of_qsts') }}" required
                    class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>

            <!-- Time Limit -->
            <div>
                <label for="time_allotted" class="text-sm text-gray-300">Time Limit (in minutes)</label>
                <input type="number" placeholder="Enter Time In Minutes (e.g. 30)" name="time_allotted" id="time_allotted" value="{{ old('time_allotted') }}" required
                    class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label for="available_from" class="text-sm text-gray-300">Available From</label>
                    <input type="datetime-local" name="available_from" id="available_from" value="{{ old('available_from') }}"
                        class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div>
                    <label for="available_until" class="text-sm text-gray-300">Available Until</label>
                    <input type="datetime-local" name="available_until" id="available_until" value="{{ old('available_until') }}"
                        class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label for="pass_percentage" class="text-sm text-gray-300">Pass Percentage</label>
                    <input type="number" min="0" max="100" name="pass_percentage" id="pass_percentage" value="{{ old('pass_percentage', 50) }}"
                        class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div>
                    <label for="max_attempts" class="text-sm text-gray-300">Max Attempts</label>
                    <input type="number" min="1" name="max_attempts" id="max_attempts" value="{{ old('max_attempts') }}" placeholder="Unlimited"
                        class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-4 rounded-lg border border-gray-700 bg-gray-900 p-4">
                <label class="flex items-center gap-3 text-sm text-gray-300">
                    <input type="hidden" name="randomize_questions" value="0">
                    <input type="checkbox" name="randomize_questions" value="1" {{ old('randomize_questions') ? 'checked' : '' }} class="accent-indigo-500">
                    Randomize questions
                </label>

                <label class="flex items-center gap-3 text-sm text-gray-300">
                    <input type="hidden" name="randomize_options" value="0">
                    <input type="checkbox" name="randomize_options" value="1" {{ old('randomize_options') ? 'checked' : '' }} class="accent-indigo-500">
                    Randomize options
                </label>

                <label class="flex items-center gap-3 text-sm text-gray-300">
                    <input type="hidden" name="review_enabled" value="0">
                    <input type="checkbox" name="review_enabled" value="1" {{ old('review_enabled', '1') ? 'checked' : '' }} class="accent-indigo-500">
                    Show review after submit
                </label>
            </div>

            <!-- Buttons -->
            <div class="flex flex-col-reverse gap-4 sm:flex-row sm:justify-end">
                <button type="submit"
                    class="w-full rounded-lg bg-linear-to-r from-indigo-500 to-purple-500 px-6 py-3 shadow hover:opacity-90 sm:w-auto sm:py-2">
                    Create Quiz
                </button>
            </div>

        </form>
    </div>

</main>
@endsection
