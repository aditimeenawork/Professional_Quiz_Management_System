@php
    $userLinks = [
        ['label' => 'Dashboard', 'href' => '/user/dashboard', 'active' => request()->is('user/dashboard')],
        ['label' => 'Quizzes', 'href' => '/user/quizzes', 'active' => request()->is('user/quizzes') || request()->is('user/quiz/*/attempt')],
        ['label' => 'Profile', 'href' => '/user/profile', 'active' => request()->is('user/profile') || request()->is('user/attempts/*')],
    ];
    $userIdentity = auth()->user()?->name ?: auth()->user()?->email ?: 'User';
    $userInitial = strtoupper(substr($userIdentity, 0, 1));
    $desktopLinkBase = 'inline-flex items-center rounded-lg border px-4 py-2 text-sm font-medium transition';
    $mobileLinkBase = 'inline-flex w-full items-center justify-between rounded-lg px-4 py-3 text-sm font-medium transition';
@endphp

<header data-header-root class="sticky top-0 z-20 border-b border-gray-800/80 bg-gray-950/85 shadow-sm shadow-gray-950/40 backdrop-blur">
    <div class="relative px-3 py-4 sm:px-4 lg:px-5">
        <div class="flex items-start justify-between gap-3 sm:gap-4">
            <div class="flex min-w-0 flex-1 items-start gap-2 sm:gap-3">
                <button
                    type="button"
                    data-sidebar-open
                    aria-controls="user-sidebar"
                    aria-expanded="false"
                    aria-label="Open sidebar navigation"
                    class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-gray-700 bg-gray-900/80 text-gray-300 transition hover:border-indigo-400 hover:bg-gray-800 hover:text-white lg:hidden"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 5h5v14H4z" />
                        <path d="M13 7h7M13 12h7M13 17h7" />
                    </svg>
                </button>

                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold uppercase tracking-wide text-indigo-400">Student Area</p>
                    <h1 class="mt-1 truncate text-xl font-semibold tracking-wide text-white sm:text-2xl">@yield('page_title', 'User Dashboard')</h1>
                    <p class="mt-1 hidden max-w-3xl text-sm text-gray-400 md:block">@yield('page_subtitle', 'Choose a published quiz and begin when you are ready.')</p>
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                <nav class="hidden items-center gap-1 xl:gap-2 lg:flex">
                    @foreach($userLinks as $link)
                        <a
                            href="{{ $link['href'] }}"
                            class="{{ $desktopLinkBase }} {{ $link['active'] ? 'border-indigo-500/30 bg-indigo-500/15 text-indigo-200' : 'border-transparent text-gray-300 hover:border-gray-700 hover:bg-gray-800 hover:text-white' }}"
                        >
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </nav>

                <button
                    type="button"
                    data-header-menu-toggle
                    aria-controls="user-header-menu"
                    aria-expanded="false"
                    aria-label="Toggle user quick links"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-gray-700 bg-gray-900/80 text-gray-300 transition hover:border-indigo-400 hover:bg-gray-800 hover:text-white lg:hidden"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>

                <div class="flex items-center gap-3 rounded-xl border border-gray-800 bg-gray-900/80 px-3 py-2 shadow-sm shadow-gray-950/40">
                    <div class="hidden min-w-0 text-right sm:block">
                        <p class="max-w-44 truncate text-sm font-medium text-white">{{ auth()->user()?->name }}</p>
                        <p class="max-w-52 truncate text-xs text-gray-400">{{ auth()->user()?->email }}</p>
                    </div>

                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-linear-to-br from-indigo-500 to-purple-500 text-sm font-semibold text-white">
                        {{ $userInitial }}
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute inset-x-0 top-full z-40 mt-3 lg:hidden">
            <div
                id="user-header-menu"
                data-header-menu-panel
                aria-hidden="true"
                class="pointer-events-none invisible translate-y-2 opacity-0 transition duration-200 ease-out"
            >
                <div class="overflow-hidden rounded-xl border border-gray-800 bg-gray-900/95 shadow-2xl shadow-gray-950/60 backdrop-blur">
                    <div class="border-b border-gray-800 px-4 py-3">
                        <p class="truncate text-sm font-medium text-white">{{ auth()->user()?->name }}</p>
                        <p class="mt-1 truncate text-xs text-gray-400">{{ auth()->user()?->email }}</p>
                    </div>

                    <nav class="flex flex-col gap-2 p-3 text-sm">
                        @foreach($userLinks as $link)
                            <a
                                data-header-menu-link
                                href="{{ $link['href'] }}"
                                class="{{ $mobileLinkBase }} {{ $link['active'] ? 'border border-indigo-500/30 bg-indigo-500/15 text-indigo-200' : 'text-gray-300 hover:border-gray-700 hover:bg-gray-800 hover:text-white' }}"
                            >
                                <span>{{ $link['label'] }}</span>
                                <span class="text-xs text-gray-500">&rsaquo;</span>
                            </a>
                        @endforeach
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>
