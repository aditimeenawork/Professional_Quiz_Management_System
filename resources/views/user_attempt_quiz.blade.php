@extends('layouts.user_dashboard')

@section('title', $quiz->quiz_title)
@section('page_title', $quiz->quiz_title)
@section('page_subtitle', 'Complete the quiz before the allotted time ends.')

@section('content')
<div class="space-y-8">
    <section class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
        <div class="min-w-0">
            <a href="/user/quizzes" class="text-sm font-semibold text-indigo-400 hover:text-indigo-300">Back to Quizzes</a>
            <h2 class="mt-3 text-3xl font-bold text-white">{{ $quiz->quiz_title }}</h2>
            @if(!empty($quiz->quiz_description))
                <p class="mt-2 max-w-3xl text-gray-400">{{ $quiz->quiz_description }}</p>
            @endif
            <p class="mt-3 text-sm text-gray-400">
                Pass mark: {{ $quiz->pass_percentage }}% | Attempt expires at {{ $attempt->expires_at->format('M d, Y h:i A') }}
            </p>
        </div>

        <div class="rounded-xl border border-gray-700 bg-gray-800/70 px-5 py-4 shadow-lg md:text-right">
            <p class="text-sm text-gray-400">Time Remaining</p>
            <p id="quiz-timer" class="mt-1 text-2xl font-bold text-indigo-400" data-duration="{{ $durationSeconds }}">
                {{ floor($durationSeconds / 60) }}:{{ str_pad($durationSeconds % 60, 2, '0', STR_PAD_LEFT) }}
            </p>
        </div>
    </section>

    <form id="quiz-attempt-form" action="/user/quiz/{{ $quiz->id }}/attempt" method="POST" class="space-y-6">
        @csrf
        <input type="hidden" name="attempt_id" value="{{ $attempt->id }}">

        @foreach($quiz->questions as $index => $question)
            <section class="rounded-xl border border-gray-700 bg-gray-800/70 p-6 shadow-lg">
                <div class="flex flex-col gap-2 md:flex-row md:items-start md:justify-between">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-indigo-400">Question {{ $index + 1 }}</p>
                        <h2 class="mt-2 text-lg font-semibold text-white">{{ $question->question_text }}</h2>
                    </div>
                    <span class="rounded-full border border-gray-700 bg-gray-900 px-3 py-1 text-sm text-gray-300">
                        {{ $question->points }} {{ $question->points === 1 ? 'point' : 'points' }}
                    </span>
                </div>

                @if($question->media_path)
                    <img src="{{ asset('storage/'.$question->media_path) }}" class="mt-4 max-h-72 w-full rounded-lg border border-gray-700 object-contain">
                @endif

                @if($question->video_url)
                    <div class="mt-4 overflow-hidden rounded-lg border border-gray-700 bg-gray-900">
                        <iframe
                            src="{{ $question->video_embed_url }}"
                            title="Question video"
                            class="aspect-video w-full"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen
                        ></iframe>
                    </div>
                @endif

                <div class="mt-5 space-y-3">
                    @if(in_array($question->question_type, ['binary', 'single_choice']))
                        @foreach($question->display_options ?? [] as $option)
                            <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-700 bg-gray-900 px-4 py-3 text-gray-300 hover:border-indigo-500">
                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option['index'] }}" class="mt-1 accent-indigo-500">
                                <span>
                                    {{ $option['text'] }}
                                    @if(!empty($option['image']))
                                        <img src="{{ asset('storage/'.$option['image']) }}" class="mt-3 max-h-32 rounded-lg border border-gray-700">
                                    @endif
                                </span>
                            </label>
                        @endforeach
                    @elseif($question->question_type === 'multiple_choice')
                        @foreach($question->display_options ?? [] as $option)
                            <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-700 bg-gray-900 px-4 py-3 text-gray-300 hover:border-indigo-500">
                                <input type="checkbox" name="answers[{{ $question->id }}][]" value="{{ $option['index'] }}" class="mt-1 accent-indigo-500">
                                <span>
                                    {{ $option['text'] }}
                                    @if(!empty($option['image']))
                                        <img src="{{ asset('storage/'.$option['image']) }}" class="mt-3 max-h-32 rounded-lg border border-gray-700">
                                    @endif
                                </span>
                            </label>
                        @endforeach
                    @elseif($question->question_type === 'number_input')
                        <input type="number" name="answers[{{ $question->id }}]"
                            class="w-full rounded-lg border border-gray-700 bg-gray-900 px-4 py-3 text-white outline-none focus:ring-2 focus:ring-indigo-500"
                            placeholder="Enter your answer">
                    @elseif($question->question_type === 'text_input')
                        <input type="text" name="answers[{{ $question->id }}]"
                            class="w-full rounded-lg border border-gray-700 bg-gray-900 px-4 py-3 text-white outline-none focus:ring-2 focus:ring-indigo-500"
                            placeholder="Enter your answer">
                    @endif
                </div>
            </section>
        @endforeach

        <div class="flex">
            <button type="submit" class="w-full rounded-lg bg-green-500 px-6 py-3 font-semibold text-white shadow-lg hover:bg-green-400 sm:ml-auto sm:w-auto">
                Submit Quiz
            </button>
        </div>
    </form>

    <script>
        const timer = document.getElementById('quiz-timer');
        const form = document.getElementById('quiz-attempt-form');
        let remainingSeconds = Number(timer.dataset.duration);

        function renderTimer() {
            const minutes = Math.floor(Math.max(remainingSeconds, 0) / 60);
            const seconds = Math.max(remainingSeconds, 0) % 60;
            timer.textContent = `${minutes}:${String(seconds).padStart(2, '0')}`;
        }

        renderTimer();

        const countdown = setInterval(() => {
            remainingSeconds -= 1;
            renderTimer();

            if (remainingSeconds <= 0) {
                clearInterval(countdown);
                form.requestSubmit();
            }
        }, 1000);
    </script>
</div>
@endsection
