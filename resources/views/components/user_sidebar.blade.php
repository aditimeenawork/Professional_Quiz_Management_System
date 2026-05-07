<aside id="user-sidebar" data-sidebar-panel class="fixed inset-y-0 left-0 z-40 flex w-72 max-w-[85vw] -translate-x-full flex-col border-r border-gray-800 bg-linear-to-b from-gray-950 to-gray-900 transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:h-screen lg:w-64 lg:max-w-none lg:translate-x-0">
    <div class="flex items-center justify-between p-6">
        <a href="/user/dashboard" class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-500/15 text-sm font-bold text-indigo-200">
                QU
            </span>
            <span class="text-2xl font-bold tracking-wide text-indigo-400">Quiz User</span>
        </a>

        <button type="button" data-sidebar-close aria-label="Close sidebar navigation" class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-gray-700 text-gray-300 hover:bg-gray-800 lg:hidden">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                <path d="M6 6l12 12M18 6L6 18" />
            </svg>
        </button>
    </div>

    <nav class="flex-1 space-y-2 overflow-y-auto px-4 pb-6">
        <a data-sidebar-link href="/user/dashboard" class="flex items-center gap-3 rounded-lg px-4 py-3 transition {{ request()->is('user/dashboard') ? 'bg-indigo-500/20 text-indigo-400 hover:bg-indigo-500/30' : 'hover:bg-gray-800' }}">
            Dashboard
        </a>

        <a data-sidebar-link href="/user/quizzes" class="flex items-center gap-3 rounded-lg px-4 py-3 transition {{ request()->is('user/quizzes') || request()->is('user/quiz/*/attempt') ? 'bg-indigo-500/20 text-indigo-400 hover:bg-indigo-500/30' : 'hover:bg-gray-800' }}">
            Available Quizzes
        </a>

        <a data-sidebar-link href="/user/profile" class="flex items-center gap-3 rounded-lg px-4 py-3 transition {{ request()->is('user/profile') || request()->is('user/attempts/*') ? 'bg-indigo-500/20 text-indigo-400 hover:bg-indigo-500/30' : 'hover:bg-gray-800' }}">
            Profile
        </a>
    </nav>

    <div class="border-t border-gray-800 p-4">
        <form action="/user/logout" method="POST">
            @csrf
            <button type="submit" class="w-full rounded-lg bg-linear-to-r from-indigo-500 to-purple-500 py-2 shadow-lg hover:opacity-90">
                Logout
            </button>
        </form>
    </div>
</aside>
