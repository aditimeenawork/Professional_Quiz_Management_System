@extends('layouts.admin_dashboard')
@section('title', 'Edit Question')
@section('content')
<main class="p-6 flex justify-center items-start">

    <div class="w-full max-w-3xl bg-gray-800/60 backdrop-blur border border-gray-700 rounded-xl p-8 shadow-lg">

        <h1 class="text-2xl font-bold mb-6">Edit Question</h1>

        <form class="space-y-6">
            @csrf
            <!-- Question -->
            <div>
                <label class="text-sm text-gray-300">Question</label>
                <textarea rows="3" class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 outline-none">
            What is the output of System.out.println(2+2)?
                </textarea>
            </div>

            <!-- Quiz -->
            <div>
                <label class="text-sm text-gray-300">Select Quiz</label>
                <select class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2">
                    <option selected>Java Basics</option>
                    <option>Python Quiz</option>
                </select>
            </div>

            <!-- Difficulty -->
            <div>
                <label class="text-sm text-gray-300">Difficulty</label>
                <select class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2">
                    <option selected>Easy</option>
                    <option>Medium</option>
                    <option>Hard</option>
                </select>
            </div>

            <!-- Options -->
            <div>
                <label class="text-sm text-gray-300">Options</label>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-3">

                    <input type="text" value="3"
                        class="bg-gray-900 border border-gray-700 rounded-lg px-4 py-2">

                    <input type="text" value="4"
                        class="bg-gray-900 border border-green-500 text-green-400 rounded-lg px-4 py-2">

                    <input type="text" value="22"
                        class="bg-gray-900 border border-gray-700 rounded-lg px-4 py-2">

                    <input type="text" value="Error"
                        class="bg-gray-900 border border-gray-700 rounded-lg px-4 py-2">

                </div>
            </div>

            <!-- Correct Answer -->
            <div>
                <label class="text-sm text-gray-300">Correct Answer</label>
                <select class="w-full mt-2 bg-gray-900 border border-gray-700 rounded-lg px-4 py-2">
                    <option>Option 1</option>
                    <option selected>Option 2</option>
                    <option>Option 3</option>
                    <option>Option 4</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-4">
                <button type="button" class="px-5 py-2 bg-gray-700 rounded-lg hover:bg-gray-600">
                    Cancel
                </button>

                <button type="submit"
                    class="px-6 py-2 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-lg shadow hover:opacity-90">
                    Update Question
                </button>
            </div>

        </form>
    </div>

</main>
@endsection
