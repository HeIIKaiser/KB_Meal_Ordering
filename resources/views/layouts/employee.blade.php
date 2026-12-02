<!DOCTYPE html>
<html lang="sk" data-theme="kbz">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    @php $appName = app(\App\Support\Settings::class)->appName(); @endphp
    <title>{{ isset($title) ? $title.' – ' : '' }}{{ $appName }}</title>
    <meta name="theme-color" content="#047857">
    {{-- Light/dark before the first paint (no flash): the person's choice on this device, else the device setting. --}}
    <script>
        (function () {
            var KEY = 'kbz-theme', root = document.documentElement;
            function stored() { try { return localStorage.getItem(KEY); } catch (e) { return null; } }
            function system() { return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'; }
            function apply(mode) {
                root.setAttribute('data-theme', mode === 'dark' ? 'kbz-dark' : 'kbz');
                var meta = document.querySelector('meta[name="theme-color"]');
                if (meta) meta.setAttribute('content', mode === 'dark' ? '#1c1917' : '#047857');
                document.querySelectorAll('[data-theme-toggle]').forEach(function (b) {
                    b.setAttribute('aria-label', mode === 'dark' ? 'Prepnúť na svetlý režim' : 'Prepnúť na tmavý režim');
                    b.setAttribute('title', b.getAttribute('aria-label'));
                    b.setAttribute('aria-pressed', mode === 'dark' ? 'true' : 'false');
                });
            }
            apply(stored() || system());
            if (window.matchMedia) {
                window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function () { if (!stored()) apply(system()); });
            }
            document.addEventListener('DOMContentLoaded', function () { apply(stored() || system()); });
            document.addEventListener('click', function (e) {
                var btn = e.target.closest && e.target.closest('[data-theme-toggle]');
                if (!btn) return;
                var next = root.getAttribute('data-theme') === 'kbz-dark' ? 'light' : 'dark';
                try { localStorage.setItem(KEY, next); } catch (err) {}
                apply(next);
            });
        })();
    </script>
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" href="/icons/icon-192.png" type="image/png">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="{{ $appName }}">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-base-200 text-base-content antialiased">
    @php $me = auth('employee')->user(); @endphp

    <header class="sticky top-0 z-30 border-b border-transparent bg-header text-header-content shadow [[data-theme=kbz-dark]_&]:border-base-300">
        <div class="mx-auto flex max-w-[1600px] items-center justify-between gap-3 px-4 py-2">
            <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight">{{ $appName }}</a>
            <div class="flex min-w-0 items-center gap-1">
                @if ($me)
                    <nav class="hidden items-center gap-1 text-base font-semibold sm:flex" aria-label="Hlavná ponuka">
                        @foreach ([['home', 'Objednávky'], ['month', 'Môj mesiac'], ['account', 'Účet']] as [$route, $label])
                            <a href="{{ route($route) }}" @class(['btn btn-ghost h-11 border-0 px-3 text-base font-semibold text-header-content hover:bg-header-active', 'bg-header-active' => request()->routeIs($route)])>{{ $label }}</a>
                        @endforeach
                    </nav>
                    <span class="truncate text-sm opacity-90 sm:hidden">{{ $me->fullName() }}</span>
                @endif
                {{-- Light / dark (the script in <head> handles the click and remembers it on this device) --}}
                <button type="button" data-theme-toggle aria-label="Prepnúť na tmavý režim" title="Prepnúť na tmavý režim" aria-pressed="false"
                        class="theme-toggle btn btn-ghost btn-circle h-11 w-11 min-h-11 shrink-0 border-0 bg-transparent text-header-content shadow-none hover:bg-header-active">
                    <svg class="icon-moon h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
                    <svg class="icon-sun h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                </button>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-[1600px] px-3 pb-28 pt-3 sm:px-4 sm:pb-10">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    @if ($me)
        {{-- Bottom navigation on phones --}}
        <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-base-300 bg-base-100 pb-[env(safe-area-inset-bottom)] sm:hidden" aria-label="Hlavná ponuka">
            <div class="grid grid-cols-3 text-center text-sm font-semibold">
                @foreach ([['home', 'Objednávky', 'M4 6h16M4 12h16M4 18h10'], ['month', 'Môj mesiac', 'M7 3v3m10-3v3M4 9h16M5 6h14a1 1 0 011 1v12a1 1 0 01-1 1H5a1 1 0 01-1-1V7a1 1 0 011-1z'], ['account', 'Účet', 'M12 12a4 4 0 100-8 4 4 0 000 8zm-7 9a7 7 0 0114 0']] as [$route, $label, $icon])
                    <a href="{{ route($route) }}" @class(['flex flex-col items-center gap-1 py-2.5', 'text-primary' => request()->routeIs($route), 'text-neutral' => ! request()->routeIs($route)])>
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icon }}"/></svg>
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </nav>
    @endif

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js').catch(() => {}));
        }
    </script>
</body>
</html>
