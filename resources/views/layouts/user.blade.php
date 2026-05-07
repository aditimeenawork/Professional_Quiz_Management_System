<!DOCTYPE html>
<html lang="en" class="bg-gray-900 text-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quiz System')</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-gray-900 text-gray-100">
    @include('components.public_header')

    <main class="mx-auto w-full max-w-7xl px-3 py-6 sm:px-4 sm:py-8 lg:px-6">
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

        @yield('content')
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const header = document.querySelector('[data-public-header]');
            const toggleButton = document.querySelector('[data-public-menu-toggle]');
            const menuPanel = document.querySelector('[data-public-menu-panel]');

            if (!header || !toggleButton || !menuPanel) {
                return;
            }

            const setMenuState = (expanded) => {
                toggleButton.setAttribute('aria-expanded', expanded ? 'true' : 'false');
                menuPanel.setAttribute('aria-hidden', expanded ? 'false' : 'true');
                menuPanel.classList.toggle('pointer-events-none', !expanded);
                menuPanel.classList.toggle('invisible', !expanded);
                menuPanel.classList.toggle('opacity-0', !expanded);
                menuPanel.classList.toggle('translate-y-2', !expanded);
                menuPanel.classList.toggle('opacity-100', expanded);
                menuPanel.classList.toggle('translate-y-0', expanded);
            };

            toggleButton.addEventListener('click', () => {
                const expanded = toggleButton.getAttribute('aria-expanded') === 'true';
                setMenuState(!expanded);
            });

            menuPanel.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => setMenuState(false));
            });

            document.addEventListener('click', (event) => {
                if (!header.contains(event.target)) {
                    setMenuState(false);
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    setMenuState(false);
                }
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 768) {
                    setMenuState(false);
                }
            });
        });
    </script>
</body>
</html>
