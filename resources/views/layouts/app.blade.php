<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#059669">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Kaslo">
    <title>{{ $title ?? 'Kaslo — Catatan Keuangan' }}</title>

    <script>
        (function() {
            const applyTheme = () => {
                const stored = localStorage.getItem('kaslo_theme');
                const isDark = stored === 'dark' || (!stored && window.matchMedia('(prefers-color-scheme: dark)')
                    .matches);
                document.documentElement.classList.toggle('dark', isDark);
            };
            applyTheme();
            document.addEventListener('livewire:navigated', applyTheme);
        })();
    </script>

    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" type="image/svg+xml" href="/icons/icon.svg">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body
    class="bg-slate-200 dark:bg-slate-950 text-slate-800 dark:text-slate-100 flex justify-center min-h-screen antialiased selection:bg-emerald-100 selection:text-emerald-900">

    <div class="w-full max-w-md bg-slate-50 dark:bg-slate-950 min-h-screen flex flex-col relative shadow-2xl">
        {{ $slot }}

        @php
            $isDashboard = request()->routeIs('dashboard');
            $isReports = request()->routeIs('reports');
            $isBudgets = request()->routeIs('budgets');
            $isMore = request()->routeIs('more', 'wallets', 'categories', 'transactions', 'profile');
        @endphp

        <nav
            class="bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 px-6 py-2.5 pb-[calc(0.625rem+env(safe-area-inset-bottom))] flex justify-between items-center fixed bottom-0 w-full max-w-md z-20">
            <a href="{{ route('dashboard') }}" wire:navigate
                class="flex flex-col items-center gap-1 {{ $isDashboard ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400 hover:text-slate-600 dark:hover:text-slate-300' }} transition">
                @if ($isDashboard)
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z">
                        </path>
                    </svg>
                @else
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                @endif
                <span class="text-[10px] {{ $isDashboard ? 'font-bold' : 'font-medium' }}">Beranda</span>
            </a>

            <a href="{{ route('reports') }}" wire:navigate
                class="flex flex-col items-center gap-1 {{ $isReports ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400 hover:text-slate-600 dark:hover:text-slate-300' }} transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>
                </svg>
                <span class="text-[10px] {{ $isReports ? 'font-bold' : 'font-medium' }}">Laporan</span>
            </a>

            <div class="relative -top-5">
                <button type="button" x-data @click="window.Livewire?.dispatch('open-quick-transaction')"
                    aria-label="Catat Transaksi Baru"
                    class="w-14 h-14 rounded-full bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white shadow-lg shadow-emerald-600/30 flex items-center justify-center transition cursor-pointer">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4">
                        </path>
                    </svg>
                </button>
            </div>

            <a href="{{ route('budgets') }}" wire:navigate
                class="flex flex-col items-center gap-1 {{ $isBudgets ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400 hover:text-slate-600 dark:hover:text-slate-300' }} transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                    </path>
                </svg>
                <span class="text-[10px] {{ $isBudgets ? 'font-bold' : 'font-medium' }}">Anggaran</span>
            </a>

            <a href="{{ route('more') }}" wire:navigate
                class="flex flex-col items-center gap-1 {{ $isMore ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400 hover:text-slate-600 dark:hover:text-slate-300' }} transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
                <span class="text-[10px] {{ $isMore ? 'font-bold' : 'font-medium' }}">Lainnya</span>
            </a>
        </nav>

        {{-- Bottom Sheet Modal Input Cepat --}}
        @livewire('quick-transaction-modal')

        {{-- Toast Notification --}}
        <div x-data="{ show: false, message: '' }"
            @notify.window="message = $event.detail.message ?? $event.detail; show = true; setTimeout(() => show = false, 2600)"
            x-show="show" x-transition.opacity x-cloak
            class="fixed top-5 left-1/2 -translate-x-1/2 z-50 bg-slate-900 dark:bg-slate-800 text-white text-xs font-semibold px-4 py-2.5 rounded-full shadow-lg border border-slate-700/50">
            <span x-text="message"></span>
        </div>
    </div>

    @livewireScripts
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch(() => {});
            });
        }
    </script>
</body>

</html>
