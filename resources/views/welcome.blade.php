@extends('layouts.user')

@section('title', 'Quiz System - Welcome')

@section('content')
<div class="flex min-h-[calc(100vh-12rem)] flex-col justify-center">
    <section class="mx-auto flex w-full max-w-5xl flex-col items-center text-center">
        <p class="text-sm font-semibold uppercase tracking-wide text-indigo-400">Quiz System</p>
        <h1 class="mt-4 text-4xl font-bold leading-tight sm:text-5xl lg:text-6xl">
            Test Your Knowledge
            <span class="block text-indigo-400">Build. Play. Learn.</span>
        </h1>

        <p class="mt-6 max-w-2xl text-base leading-7 text-gray-400 sm:text-lg">
            Create quizzes, challenge users, and track performance with a modern quiz platform.
        </p>

        <div class="mt-10 grid w-full max-w-4xl grid-cols-1 gap-6 md:grid-cols-2">
            <div class="rounded-xl border border-gray-700 bg-gray-800/60 p-6 shadow-lg transition hover:scale-[1.02]">
                <h2 class="text-xl font-semibold text-white">Admin Panel</h2>
                <p class="mt-3 text-sm leading-6 text-gray-400">
                    Create quizzes, manage questions, and monitor results.
                </p>
                <a href="/admin/login" class="mt-6 inline-flex w-full justify-center rounded-lg bg-linear-to-r from-indigo-500 to-purple-500 px-4 py-3 font-semibold text-white hover:opacity-90">
                    Login as Admin
                </a>
            </div>

            <div class="rounded-xl border border-gray-700 bg-gray-800/60 p-6 shadow-lg transition hover:scale-[1.02]">
                <h2 class="text-xl font-semibold text-white">User</h2>
                <p class="mt-3 text-sm leading-6 text-gray-400">
                    Attempt quizzes and track your performance.
                </p>
                <a href="/user/login" class="mt-6 inline-flex w-full justify-center rounded-lg bg-linear-to-r from-indigo-500 to-pink-500 px-4 py-3 font-semibold text-white hover:opacity-90">
                    Login as User
                </a>
            </div>
        </div>
    </section>
</div>

<footer class="border-t border-gray-800 pt-6 text-center text-sm text-gray-500">
    Copyright 2026 Quiz System. All rights reserved.
</footer>
@endsection
