@php
    $isHome = request()->is('/');
    $desktopLinkBase = 'inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-medium transition';
    $mobileLinkBase = 'inline-flex w-full items-center justify-between rounded-lg px-4 py-3 text-sm font-medium transition';
    $inactiveLink = 'text-gray-300 hover:border-gray-700 hover:bg-gray-800 hover:text-white';
    $activeLink = 'border border-indigo-500/30 bg-indigo-500/15 text-indigo-200';
    $navLinks = [
        ['label' => 'Home', 'href' => '/', 'active' => $isHome],
    ];
    $ctaLink = null;

    if (auth()->check()) {
        if (auth()->user()->isAdmin()) {
            $navLinks[] = ['label' => 'Dashboard', 'href' => '/admin/dashboard', 'active' => request()->is('admin/*')];
        } else {
            $navLinks[] = ['label' => 'Quizzes', 'href' => '/user/quizzes', 'active' => request()->is('user/dashboard') || request()->is('user/quizzes') || request()->is('user/quiz/*/attempt')];
            $navLinks[] = ['label' => 'Profile', 'href' => '/user/profile', 'active' => request()->is('user/profile') || request()->is('user/attempts/*')];
        }
    } else {
        $navLinks[] = ['label' => 'User Login', 'href' => '/user/login', 'active' => request()->is('user/login')];
        $navLinks[] = ['label' => 'Admin Login', 'href' => '/admin/login', 'active' => request()->is('admin/login')];

        if (! $isHome) {
            $ctaLink = ['label' => 'Sign Up', 'href' => '/user/signup'];
        }
    }
@endphp

<header data-public-header class="sticky top-0 z-30 border-b border-gray-800/80 bg-gray-950/85 shadow-sm shadow-gray-950/40 backdrop-blur">
    <div class="mx-auto max-w-7xl px-3 sm:px-4 lg:px-6">
        <div class="relative py-3">
            <div class="flex items-center justify-between gap-3 sm:gap-4">
            <a href="/" class="flex min-w-0 items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-linear-to-br from-indigo-500 to-purple-500 text-sm font-bold text-white shadow-lg shadow-indigo-950/40">
                    QS
                </span>

                <span class="min-w-0">
                    <span class="block truncate text-base font-semibold tracking-wide text-white sm:text-lg">Quiz System</span>
                    <span class="hidden text-xs text-gray-400 sm:block">Assessments and performance tracking</span>
                </span>
            </a>

            <button
                type="button"
                data-public-menu-toggle
                aria-controls="public-mobile-menu"
                aria-expanded="false"
                aria-label="Toggle navigation"
                class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-gray-700 bg-gray-900/80 text-gray-300 transition hover:border-indigo-400 hover:bg-gray-800 hover:text-white md:hidden"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>

            <nav class="hidden items-center gap-1 lg:gap-2 md:flex">
                @foreach($navLinks as $link)
                    <a href="{{ $link['href'] }}" class="{{ $desktopLinkBase }} {{ $link['active'] ? $activeLink : $inactiveLink }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach

                @if($ctaLink)
                    <a href="{{ $ctaLink['href'] }}" class="ml-1 inline-flex items-center justify-center rounded-lg bg-indigo-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-400">
                        {{ $ctaLink['label'] }}
                    </a>
                @endif
            </nav>
            </div>

            <div class="absolute inset-x-0 top-full z-40 mt-3 md:hidden">
                <div
                    id="public-mobile-menu"
                    data-public-menu-panel
                    aria-hidden="true"
                    class="pointer-events-none invisible translate-y-2 opacity-0 transition duration-200 ease-out"
                >
                    <div class="overflow-hidden rounded-xl border border-gray-800 bg-gray-900/95 shadow-2xl shadow-gray-950/60 backdrop-blur">
                        <nav class="flex flex-col gap-2 p-3 text-sm">
                            @foreach($navLinks as $link)
                                <a href="{{ $link['href'] }}" class="{{ $mobileLinkBase }} {{ $link['active'] ? $activeLink : $inactiveLink }}">
                                    <span>{{ $link['label'] }}</span>
                                    <span class="text-xs text-gray-500">&rsaquo;</span>
                                </a>
                            @endforeach

                            @if($ctaLink)
                                <div class="mt-1 border-t border-gray-800 pt-3">
                                    <a href="{{ $ctaLink['href'] }}" class="inline-flex w-full items-center justify-center rounded-lg bg-indigo-500 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-400">
                                        {{ $ctaLink['label'] }}
                                    </a>
                                </div>
                            @endif
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
