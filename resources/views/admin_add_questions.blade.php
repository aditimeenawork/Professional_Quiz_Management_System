@extends('layouts.admin_dashboard')

@section('title', 'Add Question')

@section('content')
<main class="flex justify-center px-4 py-6 sm:px-6">
    <div class="w-full max-w-5xl rounded-2xl border border-gray-700 bg-gray-800/70 p-5 shadow-xl sm:p-8">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-white">Add Question</h1>
                <p class="text-gray-400 mt-1">
                    Quiz: <span class="text-indigo-400 font-semibold">{{ $quiz->quiz_title }}</span>
                </p>
            </div>

            <div class="w-full rounded-xl border border-gray-700 bg-gray-900 px-4 py-3 text-sm text-gray-300 md:w-auto">
                Added: <span class="text-white font-semibold">{{ $questionsAdded }}</span> /
                <span class="text-indigo-400 font-semibold">{{ $quiz->no_of_qsts }}</span>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-lg border border-green-500/30 bg-green-500/10 px-4 py-3 text-green-300">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-red-300">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-red-300">
                <ul class="space-y-1">
                    @foreach($errors->all() as $error)
                        <li>- {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/admin/quiz/{{ $quiz->id }}/add_questions" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <!-- Question Content -->
            <div class="rounded-2xl border border-gray-700 bg-gray-900/70 p-5 sm:p-6">
                <h2 class="text-lg font-semibold text-indigo-400 mb-5">Question Details</h2>

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Question Text</label>
                        <textarea
                            name="question_text"
                            rows="4"
                            class="w-full rounded-xl bg-gray-800 border border-gray-700 px-4 py-3 text-white outline-none focus:ring-2 focus:ring-indigo-500"
                            placeholder="Enter your question here..."
                        >{{ old('question_text') }}</textarea>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Question Type</label>
                            <select
                                id="question_type"
                                name="question_type"
                                class="w-full rounded-xl bg-gray-800 border border-gray-700 px-4 py-3 text-white outline-none focus:ring-2 focus:ring-indigo-500"
                            >
                                <option value="">Select Question Type</option>
                                <option value="binary">Binary (Yes/No or True/False)</option>
                                <option value="single_choice">Single Choice</option>
                                <option value="multiple_choice">Multiple Choice</option>
                                <option value="number_input">Number Input</option>
                                <option value="text_input">Text Input</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Question Image</label>
                            <input
                                type="file"
                                name="question_image"
                                class="w-full rounded-xl bg-gray-800 border border-gray-700 px-4 py-3 text-gray-300 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-500 file:px-4 file:py-2 file:text-white hover:file:bg-indigo-400"
                            >
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Video URL (optional)</label>
                        <input
                            type="text"
                            name="video_url"
                            value="{{ old('video_url') }}"
                            class="w-full rounded-xl bg-gray-800 border border-gray-700 px-4 py-3 text-white outline-none focus:ring-2 focus:ring-indigo-500"
                            placeholder="Paste YouTube or video URL"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Points</label>
                        <input
                            type="number"
                            name="points"
                            min="1"
                            value="{{ old('points', 1) }}"
                            class="w-full rounded-xl bg-gray-800 border border-gray-700 px-4 py-3 text-white outline-none focus:ring-2 focus:ring-indigo-500"
                            placeholder="Points for this question"
                        >
                    </div>
                </div>
            </div>

            <!-- Dynamic Section -->
            <div id="dynamic-fields" class="hidden rounded-2xl border border-gray-700 bg-gray-900/70 p-5 sm:p-6">
                <h2 class="text-lg font-semibold text-indigo-400 mb-5">Answer Configuration</h2>

                <!-- Binary -->
                <div id="binary-fields" class="hidden space-y-4">
                    <p class="text-sm text-gray-400">Default options are Yes / No. Select the correct answer.</p>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Correct Answer</label>
                        <select name="binary_correct" class="w-full rounded-xl bg-gray-800 border border-gray-700 px-4 py-3 text-white">
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>

                <!-- Single Choice -->
                <div id="single-choice-fields" class="hidden space-y-5">
                    <div id="single-options-wrapper" class="space-y-4"></div>

                    <button type="button" onclick="addOption('single')" class="px-4 py-2 rounded-lg bg-indigo-500 hover:bg-indigo-400 text-white">
                        + Add Option
                    </button>
                </div>

                <!-- Multiple Choice -->
                <div id="multiple-choice-fields" class="hidden space-y-5">
                    <div id="multiple-options-wrapper" class="space-y-4"></div>

                    <button type="button" onclick="addOption('multiple')" class="px-4 py-2 rounded-lg bg-indigo-500 hover:bg-indigo-400 text-white">
                        + Add Option
                    </button>
                </div>

                <!-- Number Input -->
                <div id="number-input-fields" class="hidden">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Correct Number</label>
                    <input
                        type="number"
                        name="number_correct"
                        class="w-full rounded-xl bg-gray-800 border border-gray-700 px-4 py-3 text-white"
                        placeholder="Enter correct numeric answer"
                    >
                </div>

                <!-- Text Input -->
                <div id="text-input-fields" class="hidden">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Correct Text Answer</label>
                    <input
                        type="text"
                        name="text_correct"
                        class="w-full rounded-xl bg-gray-800 border border-gray-700 px-4 py-3 text-white"
                        placeholder="Enter correct text answer"
                    >
                </div>
            </div>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="/admin/quizzes" class="inline-flex w-full justify-center rounded-xl border border-gray-600 px-5 py-3 text-gray-300 hover:bg-gray-700 sm:w-auto">
                    Back
                </a>

                <button type="submit" class="w-full rounded-xl bg-green-500 px-6 py-3 font-semibold text-white shadow-lg hover:bg-green-400 sm:w-auto">
                    Save Question
                </button>
            </div>
        </form>
    </div>
</main>

<script>
    const questionType = document.getElementById('question_type');
    const dynamicFields = document.getElementById('dynamic-fields');

    const binaryFields = document.getElementById('binary-fields');
    const singleChoiceFields = document.getElementById('single-choice-fields');
    const multipleChoiceFields = document.getElementById('multiple-choice-fields');
    const numberInputFields = document.getElementById('number-input-fields');
    const textInputFields = document.getElementById('text-input-fields');

    const singleOptionsWrapper = document.getElementById('single-options-wrapper');
    const multipleOptionsWrapper = document.getElementById('multiple-options-wrapper');

    const answerSections = [
        binaryFields,
        singleChoiceFields,
        multipleChoiceFields,
        numberInputFields,
        textInputFields,
    ];

    questionType.addEventListener('change', function () {
        resetDynamicSections();

        const value = this.value;

        if (!value) {
            dynamicFields.classList.add('hidden');
            return;
        }

        dynamicFields.classList.remove('hidden');

        if (value === 'binary') {
            binaryFields.classList.remove('hidden');
            setSectionInputsDisabled(binaryFields, false);
        }

        if (value === 'single_choice') {
            singleChoiceFields.classList.remove('hidden');
            setSectionInputsDisabled(singleChoiceFields, false);
            if (singleOptionsWrapper.children.length === 0) {
                addOption('single');
                addOption('single');
            }
        }

        if (value === 'multiple_choice') {
            multipleChoiceFields.classList.remove('hidden');
            setSectionInputsDisabled(multipleChoiceFields, false);
            if (multipleOptionsWrapper.children.length === 0) {
                addOption('multiple');
                addOption('multiple');
            }
        }

        if (value === 'number_input') {
            numberInputFields.classList.remove('hidden');
            setSectionInputsDisabled(numberInputFields, false);
        }

        if (value === 'text_input') {
            textInputFields.classList.remove('hidden');
            setSectionInputsDisabled(textInputFields, false);
        }
    });

    function resetDynamicSections() {
        answerSections.forEach((section) => {
            section.classList.add('hidden');
            setSectionInputsDisabled(section, true);
        });
    }

    function setSectionInputsDisabled(section, disabled) {
        section.querySelectorAll('input, select, textarea').forEach((input) => {
            input.disabled = disabled;
        });
    }

    function addOption(type) {
        let wrapper = type === 'single' ? singleOptionsWrapper : multipleOptionsWrapper;
        let optionCount = wrapper.children.length;

        let correctInput = '';
        if (type === 'single') {
            correctInput = `
                <label class="flex items-center gap-2 text-sm text-gray-300">
                    <input type="radio" name="single_correct" value="${optionCount}" class="accent-indigo-500">
                    Correct
                </label>
            `;
        } else {
            correctInput = `
                <label class="flex items-center gap-2 text-sm text-gray-300">
                    <input type="checkbox" name="multiple_correct[]" value="${optionCount}" class="accent-indigo-500">
                    Correct
                </label>
            `;
        }

        const optionBlock = document.createElement('div');
        optionBlock.className = "rounded-xl border border-gray-700 bg-gray-800 p-4";

        optionBlock.innerHTML = `
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <h3 class="text-white font-medium">Option ${optionCount + 1}</h3>
                <button type="button" onclick="removeOption(this, '${type}')" class="text-red-400 hover:text-red-300 text-sm">
                    Remove
                </button>
            </div>

            <div class="grid md:grid-cols-3 gap-4 items-end">
                <div class="md:col-span-2">
                    <label class="block text-sm text-gray-300 mb-2">Option Text</label>
                    <input
                        type="text"
                        name="${type}_option_text[]"
                        class="w-full rounded-xl bg-gray-900 border border-gray-700 px-4 py-3 text-white"
                        placeholder="Enter option text"
                    >
                </div>

                <div>
                    <label class="block text-sm text-gray-300 mb-2">Option Image</label>
                    <input
                        type="file"
                        name="${type}_option_image[]"
                        class="w-full rounded-xl bg-gray-900 border border-gray-700 px-3 py-3 text-gray-300 file:mr-2 file:rounded-lg file:border-0 file:bg-indigo-500 file:px-3 file:py-2 file:text-white"
                    >
                </div>
            </div>

            <div class="mt-4">
                ${correctInput}
            </div>
        `;

        wrapper.appendChild(optionBlock);
        refreshCorrectValues(type);
    }

    function removeOption(button, type) {
        const optionBlock = button.closest('.rounded-xl');
        optionBlock.remove();
        refreshCorrectValues(type);
    }

    function refreshCorrectValues(type) {
        let wrapper = type === 'single' ? singleOptionsWrapper : multipleOptionsWrapper;
        let optionBlocks = wrapper.children;

        Array.from(optionBlocks).forEach((block, index) => {
            const title = block.querySelector('h3');
            title.textContent = `Option ${index + 1}`;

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

    resetDynamicSections();
</script>
@endsection
