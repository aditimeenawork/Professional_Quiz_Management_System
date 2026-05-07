@extends('layouts.admin_dashboard')

@section('title', 'Users')

@section('content')
<main class="space-y-6 px-4 py-6 sm:px-6">
    <div>
        <h1 class="text-2xl font-bold">Users</h1>
        <p class="text-gray-400 text-sm">Registered users and account roles.</p>
    </div>

    <section class="rounded-xl border border-gray-700 bg-gray-800/70 shadow-lg overflow-hidden">
        <div class="hidden overflow-x-auto md:block">
            <table class="min-w-[40rem] w-full text-left">
                <thead class="bg-gray-900/70 text-gray-400">
                    <tr>
                        <th class="px-6 py-4 text-sm font-semibold">Name</th>
                        <th class="px-6 py-4 text-sm font-semibold">Email</th>
                        <th class="px-6 py-4 text-sm font-semibold">Role</th>
                        <th class="px-6 py-4 text-sm font-semibold">Created</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-900/40">
                            <td class="px-6 py-4 text-white font-medium">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-gray-300">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $user->isAdmin() ? 'bg-indigo-500/20 text-indigo-300' : 'bg-green-500/20 text-green-300' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-300">
                                {{ optional($user->created_at)->format('M d, Y h:i A') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-400">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="divide-y divide-gray-700 md:hidden">
            @forelse($users as $user)
                <article class="space-y-3 p-5">
                    <div>
                        <h2 class="font-semibold text-white">{{ $user->name }}</h2>
                        <p class="mt-1 break-all text-sm text-gray-400">{{ $user->email }}</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $user->isAdmin() ? 'bg-indigo-500/20 text-indigo-300' : 'bg-green-500/20 text-green-300' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                        <span class="text-sm text-gray-400">{{ optional($user->created_at)->format('M d, Y h:i A') }}</span>
                    </div>
                </article>
            @empty
                <div class="px-6 py-12 text-center text-gray-400">
                    No users found.
                </div>
            @endforelse
        </div>
    </section>
</main>
@endsection
