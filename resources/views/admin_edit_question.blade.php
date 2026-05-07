@extends('layouts.admin_dashboard')

@section('title', 'Edit Question')

@section('content')
<main class="flex justify-center px-4 py-6 sm:px-6">
    <div class="w-full max-w-5xl rounded-2xl border border-gray-700 bg-gray-800/70 p-5 shadow-xl sm:p-8">

        <!-- Header -->
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <h1 class="text-2xl font-bold text-white">Edit Question</h1>
                <p class="text-gray-400 text-sm mt-1">
                    Quiz: <span class="text-indigo-400">{{ $quiz->quiz_title }}</span>
                </p>
            </div>

            <a href="/admin/quiz/{{ $quiz->id }}/questions"
                class="inline-flex w-full justify-center rounded-lg bg-gray-700 px-4 py-3 text-white hover:bg-gray-600 sm:w-auto sm:py-2">
                Back
            </a>
        </div>

        <!-- Errors -->
        @if($errors->any())
            <div class="mb-4 text-red-400">
                @foreach($errors->all() as $error)
                    <p>- {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Form -->
        <form action="/admin/question/{{ $question->id }}/edit" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Question Text -->
            <div class="mb-6">
                <label class="text-sm text-gray-300">Question</label>
                <textarea name="question_text" rows="3"
                    class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 text-white">
                    {{ old('question_text', $question->question_text) }}
                </textarea>
            </div>

            <!-- Question Type -->
            <div class="mb-6">
                <label class="text-sm text-gray-300">Question Type</label>
                <select name="question_type" id="question_type"
                    class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 text-white">
                    <option value="binary" {{ $question->question_type == 'binary' ? 'selected' : '' }}>Binary</option>
                    <option value="single_choice" {{ $question->question_type == 'single_choice' ? 'selected' : '' }}>Single Choice</option>
                    <option value="multiple_choice" {{ $question->question_type == 'multiple_choice' ? 'selected' : '' }}>Multiple Choice</option>
                    <option value="number_input" {{ $question->question_type == 'number_input' ? 'selected' : '' }}>Number Input</option>
                    <option value="text_input" {{ $question->question_type == 'text_input' ? 'selected' : '' }}>Text Input</option>
                </select>
            </div>

            <!-- Question Image -->
            <div class="mb-6">
                <label class="text-sm text-gray-300">Question Image</label>
                <input type="file" name="question_image"
                    class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 text-white">

                @if($question->media_path)
                    <img src="{{ asset('storage/'.$question->media_path) }}" class="mt-3 h-24 max-w-full rounded object-contain">
                @endif
            </div>

            <!-- Video URL -->
            <div class="mb-6">
                <label class="text-sm text-gray-300">Video URL</label>
                <input type="text" name="video_url"
                    value="{{ old('video_url', $question->video_url) }}"
                    class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 text-white">
            </div>

            <div class="mb-6">
                <label class="text-sm text-gray-300">Points</label>
                <input type="number" min="1" name="points"
                    value="{{ old('points', $question->points) }}"
                    class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 text-white">
            </div>

            <!-- Dynamic Fields -->
            <div id="dynamic-fields">

                <!-- Binary -->
                <div id="binary" class="hidden">
                    <label class="text-gray-300">Correct Answer</label>
                    <select name="binary_correct"
                        class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 text-white">
                        <option value="Yes" {{ ($question->correct_answers[0] ?? '') == 'Yes' ? 'selected' : '' }}>Yes</option>
                        <option value="No" {{ ($question->correct_answers[0] ?? '') == 'No' ? 'selected' : '' }}>No</option>
                    </select>
                </div>

                <!-- Single Choice -->
                <div id="single_choice" class="hidden space-y-4">
                    <div id="single-options-wrapper" class="space-y-4">
                        @if($question->options)
                            @foreach($question->options as $i => $opt)
                                <div class="option-block rounded-xl border border-gray-700 bg-gray-900 p-4">
                                    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                        <h3 class="text-white font-medium">Option {{ $i + 1 }}</h3>
                                        <button type="button" onclick="removeOption(this, 'single')" class="text-red-400 hover:text-red-300 text-sm">
                                            Remove
                                        </button>
                                    </div>

                                    <input type="hidden" name="single_existing_option_image[]" value="{{ $opt['image'] ?? '' }}">

                                    <div class="grid md:grid-cols-3 gap-4 items-end">
                                        <div class="md:col-span-2">
                                            <label class="block text-sm text-gray-300 mb-2">Option Text</label>
                                            <input type="text" name="single_option_text[]" value="{{ $opt['text'] }}"
                                                class="w-full bg-gray-800 border border-gray-700 px-4 py-2 text-white rounded">
                                        </div>

                                        <div>
                                            <label class="block text-sm text-gray-300 mb-2">Option Image</label>
                                            @if(!empty($opt['image']))
                                                <img src="{{ asset('storage/'.$opt['image']) }}" class="mb-2 h-16 max-w-full rounded object-contain">
                                            @endif
                                            <input type="file" name="single_option_image[]"
                                                class="w-full bg-gray-800 border border-gray-700 px-3 py-2 text-white rounded">
                                        </div>
                                    </div>

                                    <label class="mt-4 flex items-center gap-2 text-sm text-gray-300">
                                        <input type="radio" name="single_correct" value="{{ $i }}"
                                            {{ ($question->correct_answers[0] ?? '') == $i ? 'checked' : '' }}>
                                        Correct
                                    </label>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    <button type="button" onclick="addOption('single')" class="px-4 py-2 rounded-lg bg-indigo-500 hover:bg-indigo-400 text-white">
                        + Add Option
                    </button>
                </div>

                <!-- Multiple Choice -->
                <div id="multiple_choice" class="hidden space-y-4">
                    <div id="multiple-options-wrapper" class="space-y-4">
                        @if($question->options)
                            @foreach($question->options as $i => $opt)
                                <div class="option-block rounded-xl border border-gray-700 bg-gray-900 p-4">
                                    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                        <h3 class="text-white font-medium">Option {{ $i + 1 }}</h3>
                                        <button type="button" onclick="removeOption(this, 'multiple')" class="text-red-400 hover:text-red-300 text-sm">
                                            Remove
                                        </button>
                                    </div>

                                    <input type="hidden" name="multiple_existing_option_image[]" value="{{ $opt['image'] ?? '' }}">

                                    <div class="grid md:grid-cols-3 gap-4 items-end">
                                        <div class="md:col-span-2">
                                            <label class="block text-sm text-gray-300 mb-2">Option Text</label>
                                            <input type="text" name="multiple_option_text[]" value="{{ $opt['text'] }}"
                                                class="w-full bg-gray-800 border border-gray-700 px-4 py-2 text-white rounded">
                                        </div>

                                        <div>
                                            <label class="block text-sm text-gray-300 mb-2">Option Image</label>
                                            @if(!empty($opt['image']))
                                                <img src="{{ asset('storage/'.$opt['image']) }}" class="mb-2 h-16 max-w-full rounded object-contain">
                                            @endif
                                            <input type="file" name="multiple_option_image[]"
                                                class="w-full bg-gray-800 border border-gray-700 px-3 py-2 text-white rounded">
                                        </div>
                                    </div>

                                    <label class="mt-4 flex items-center gap-2 text-sm text-gray-300">
                                        <input type="checkbox" name="multiple_correct[]" value="{{ $i }}"
                                            {{ in_array($i, $question->correct_answers ?? []) ? 'checked' : '' }}>
                                        Correct
                                    </label>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    <button type="button" onclick="addOption('multiple')" class="px-4 py-2 rounded-lg bg-indigo-500 hover:bg-indigo-400 text-white">
                        + Add Option
                    </button>
                </div>

                <!-- Number -->
                <div id="number_input" class="hidden">
                    <input type="number" name="number_correct"
                        value="{{ $question->correct_answers[0] ?? '' }}"
                        class="w-full bg-gray-900 border border-gray-700 px-4 py-2 text-white rounded">
                </div>

                <!-- Text -->
                <div id="text_input" class="hidden">
                    <input type="text" name="text_correct"
                        value="{{ $question->correct_answers[0] ?? '' }}"
                        class="w-full bg-gray-900 border border-gray-700 px-4 py-2 text-white rounded">
                </div>

            </div>

            <!-- Submit -->
            <div class="mt-6 flex">
                <button type="submit"
                    class="w-full rounded-lg bg-green-500 px-6 py-3 text-white hover:bg-green-400 sm:ml-auto sm:w-auto sm:py-2">
                    Update Question
                </button>
            </div>
        </form>
    </div>
</main>

<script>
    const type = document.getElementById('question_type');
    const singleOptionsWrapper = document.getElementById('single-options-wrapper');
    const multipleOptionsWrapper = document.getElementById('multiple-options-wrapper');

    function showFields(value) {
        document.querySelectorAll('#dynamic-fields > div').forEach((el) => {
            el.classList.add('hidden');
            setSectionInputsDisabled(el, true);
        });

        if (value) {
            const activeSection = document.getElementById(value);
            activeSection.classList.remove('hidden');
            setSectionInputsDisabled(activeSection, false);

            if (value === 'single_choice' && singleOptionsWrapper.children.length === 0) {
                addOption('single');
                addOption('single');
            }

            if (value === 'multiple_choice' && multipleOptionsWrapper.children.length === 0) {
                addOption('multiple');
                addOption('multiple');
            }
        }
    }

    function setSectionInputsDisabled(section, disabled) {
        section.querySelectorAll('input, select, textarea').forEach((input) => {
            input.disabled = disabled;
        });
    }

    function addOption(optionType) {
        const wrapper = optionType === 'single' ? singleOptionsWrapper : multipleOptionsWrapper;
        const optionCount = wrapper.children.length;
        const correctInput = optionType === 'single'
            ? `<input type="radio" name="single_correct" value="${optionCount}">`
            : `<input type="checkbox" name="multiple_correct[]" value="${optionCount}">`;

        const optionBlock = document.createElement('div');
        optionBlock.className = 'option-block rounded-xl border border-gray-700 bg-gray-900 p-4';
        optionBlock.innerHTML = `
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <h3 class="text-white font-medium">Option ${optionCount + 1}</h3>
                <button type="button" onclick="removeOption(this, '${optionType}')" class="text-red-400 hover:text-red-300 text-sm">
                    Remove
                </button>
            </div>

            <input type="hidden" name="${optionType}_existing_option_image[]" value="">

            <div class="grid md:grid-cols-3 gap-4 items-end">
                <div class="md:col-span-2">
                    <label class="block text-sm text-gray-300 mb-2">Option Text</label>
                    <input type="text" name="${optionType}_option_text[]"
                        class="w-full bg-gray-800 border border-gray-700 px-4 py-2 text-white rounded"
                        placeholder="Enter option text">
                </div>

                <div>
                    <label class="block text-sm text-gray-300 mb-2">Option Image</label>
                    <input type="file" name="${optionType}_option_image[]"
                        class="w-full bg-gray-800 border border-gray-700 px-3 py-2 text-white rounded">
                </div>
            </div>

            <label class="mt-4 flex items-center gap-2 text-sm text-gray-300">
                ${correctInput}
                Correct
            </label>
        `;

        wrapper.appendChild(optionBlock);
        refreshCorrectValues(optionType);
    }

    function removeOption(button, optionType) {
        button.closest('.option-block').remove();
        refreshCorrectValues(optionType);
    }

    function refreshCorrectValues(optionType) {
        const wrapper = optionType === 'single' ? singleOptionsWrapper : multipleOptionsWrapper;

        Array.from(wrapper.children).forEach((block, index) => {
            block.querySelector('h3').textContent = `Option ${index + 1}`;

            const radio = block.querySelector('input[type="radio"]');
            const checkbox = block.querySelector('input[type="checkbox"]');

            if (radio) {
                radio.value = index;
            }

            if (checkbox) {
                checkbox.value = index;
            }
        });
    }

    type.addEventListener('change', function () {
        showFields(this.value);
    });

    // Load initial
    showFields(type.value);
</script>

@endsection
