@extends('layouts.user')

@section('title', 'Admin Login')

@section('content')
<div class="flex min-h-[calc(100vh-9rem)] items-center justify-center py-4">
  <div class="w-full max-w-md rounded-xl border border-gray-700 bg-gray-800/70 p-6 shadow-xl sm:p-8">
    <div class="mb-8 text-center">
      <p class="text-sm font-semibold uppercase tracking-wide text-indigo-400">Admin Access</p>
      <h1 class="mt-2 text-2xl font-bold text-white">Login to manage quizzes</h1>
    </div>

    @if($errors->any())
      <div class="mb-6 rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
        @foreach($errors->all() as $error)
          <p>{{ $error }}</p>
        @endforeach
      </div>
    @endif

    @if(session('success'))
      <div class="mb-6 rounded-lg border border-green-500/30 bg-green-500/10 px-4 py-3 text-sm text-green-300">
        {{ session('success') }}
      </div>
    @endif

    <form action="/admin/login" method="POST" class="space-y-6">
      @csrf
      <div>
        <label for="admin_userid" class="block text-sm font-medium text-gray-300">Admin Email</label>
        <input id="admin_userid" type="email" name="admin_userid" value="{{ old('admin_userid') }}" required
          class="mt-2 block w-full rounded-lg border border-gray-700 bg-gray-900 px-4 py-3 text-white outline-none focus:ring-2 focus:ring-indigo-500"
          placeholder="admin@example.com" />
      </div>

      <div>
        <label for="admin_password" class="block text-sm font-medium text-gray-300">Password</label>
        <input id="admin_password" type="password" name="admin_password" required
          class="mt-2 block w-full rounded-lg border border-gray-700 bg-gray-900 px-4 py-3 text-white outline-none focus:ring-2 focus:ring-indigo-500"
          placeholder="Enter your password" />
      </div>

      <button type="submit" class="flex w-full justify-center rounded-lg bg-indigo-500 px-4 py-3 font-semibold text-white hover:bg-indigo-400">
        Sign in
      </button>
    </form>
  </div>
</div>
@endsection
