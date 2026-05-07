<!DOCTYPE html>
<html lang="en" class="bg-gray-900 text-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'User Dashboard')</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-gray-900 text-gray-100">
    <div data-sidebar-backdrop class="fixed inset-0 z-30 hidden bg-gray-950/70 lg:hidden"></div>

    <div class="min-h-screen lg:flex">
        @include('components.user_sidebar')

        <div class="flex min-h-screen min-w-0 flex-1 flex-col">
            @include('components.user_navbar')

            <div class="flex-1">
                <main class="space-y-6 px-3 py-6 sm:px-4 lg:px-5">
                    @if(session('success'))
                        <div class="rounded-lg border border-green-500/30 bg-green-500/10 px-4 py-3 text-green-300">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-red-300">
                            {{ session('error') }}
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const headerRoot = document.querySelector('[data-header-root]');
            const headerMenuToggle = document.querySelector('[data-header-menu-toggle]');
            const headerMenuPanel = document.querySelector('[data-header-menu-panel]');
            const headerMenuLinks = document.querySelectorAll('[data-header-menu-link]');
            const openButton = document.querySelector('[data-sidebar-open]');
            const closeButton = document.querySelector('[data-sidebar-close]');
            const sidebar = document.querySelector('[data-sidebar-panel]');
            const backdrop = document.querySelector('[data-sidebar-backdrop]');
            const navLinks = document.querySelectorAll('[data-sidebar-link]');

            const setHeaderMenuState = (expanded) => {
                if (!headerMenuToggle || !headerMenuPanel) {
                    return;
                }

                headerMenuToggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
                headerMenuPanel.setAttribute('aria-hidden', expanded ? 'false' : 'true');
                headerMenuPanel.classList.toggle('pointer-events-none', !expanded);
                headerMenuPanel.classList.toggle('invisible', !expanded);
                headerMenuPanel.classList.toggle('opacity-0', !expanded);
                headerMenuPanel.classList.toggle('translate-y-2', !expanded);
                headerMenuPanel.classList.toggle('opacity-100', expanded);
                headerMenuPanel.classList.toggle('translate-y-0', expanded);
            };

            if (headerRoot && headerMenuToggle && headerMenuPanel) {
                headerMenuToggle.addEventListener('click', () => {
                    const expanded = headerMenuToggle.getAttribute('aria-expanded') === 'true';
                    setHeaderMenuState(!expanded);
                });

                headerMenuLinks.forEach((link) => {
                    link.addEventListener('click', () => setHeaderMenuState(false));
                });

                document.addEventListener('click', (event) => {
                    if (!headerRoot.contains(event.target)) {
                        setHeaderMenuState(false);
                    }
                });
            }

            if (openButton && closeButton && sidebar && backdrop) {
                const setExpandedState = (expanded) => {
                    openButton.setAttribute('aria-expanded', expanded ? 'true' : 'false');
                };

                const closeSidebar = () => {
                    sidebar.classList.add('-translate-x-full');
                    backdrop.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                    setExpandedState(false);
                };

                const openSidebar = () => {
                    sidebar.classList.remove('-translate-x-full');
                    backdrop.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                    setExpandedState(true);
                    setHeaderMenuState(false);
                };

                openButton.addEventListener('click', openSidebar);
                closeButton.addEventListener('click', closeSidebar);
                backdrop.addEventListener('click', closeSidebar);
                navLinks.forEach((link) => link.addEventListener('click', closeSidebar));

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') {
                        closeSidebar();
                    }
                });

                window.addEventListener('resize', () => {
                    if (window.innerWidth >= 1024) {
                        backdrop.classList.add('hidden');
                        document.body.classList.remove('overflow-hidden');
                        setExpandedState(false);
                    }
                });
            }

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    setHeaderMenuState(false);
                }
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 1024) {
                    setHeaderMenuState(false);
                }
            });
        });
    </script>
</body>
</html>
