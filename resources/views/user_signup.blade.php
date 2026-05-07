@extends('layouts.user')

@section('title', 'User Signup')

@section('content')
<div class="flex min-h-[calc(100vh-9rem)] items-center justify-center py-4">
    <div class="w-full max-w-md rounded-xl border border-gray-700 bg-gray-800/70 p-6 shadow-xl sm:p-8">
        <div class="mb-8 text-center">
            <p class="text-sm font-semibold uppercase tracking-wide text-indigo-400">Create Profile</p>
            <h1 class="mt-2 text-2xl font-bold text-white">Sign up to start quizzes</h1>
        </div>

        @if($errors->any())
            <div class="mb-6 rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="/user/signup" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-300">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                    class="mt-2 w-full rounded-lg border border-gray-700 bg-gray-900 px-4 py-3 text-white outline-none focus:ring-2 focus:ring-indigo-500"
                    placeholder="Your name">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-300">Email address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                    class="mt-2 w-full rounded-lg border border-gray-700 bg-gray-900 px-4 py-3 text-white outline-none focus:ring-2 focus:ring-indigo-500"
                    placeholder="you@example.com">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-300">Password</label>
                <input id="password" type="password" name="password" required
                    class="mt-2 w-full rounded-lg border border-gray-700 bg-gray-900 px-4 py-3 text-white outline-none focus:ring-2 focus:ring-indigo-500"
                    placeholder="Minimum 6 characters">
            </div>

            <button type="submit" class="w-full rounded-lg bg-indigo-500 px-4 py-3 font-semibold text-white shadow-lg hover:bg-indigo-400">
                Create Account
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-400">
            Already have an account?
            <a href="/user/login" class="font-semibold text-indigo-400 hover:text-indigo-300">Login</a>
        </p>
    </div>
</div>
@endsection
