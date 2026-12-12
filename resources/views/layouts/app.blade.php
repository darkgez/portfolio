<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Portfolio Web Developer — Membangun aplikasi web modern dengan Laravel, Filament, dan Tailwind CSS.')">
    <title>@yield('title', 'Anggoro Prasetyo — Web Developer Portfolio')</title>

    <script>
        (function () {
            const saved = localStorage.getItem('portfolio-theme');
            if (saved === 'light') {
                document.documentElement.classList.remove('dark');
            } else {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-800 dark:bg-[#070B14] dark:text-slate-100 antialiased transition-colors duration-300 relative overflow-x-hidden">
    {{-- Ambient Background Decoration --}}
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute inset-0 bg-grid-pattern opacity-80 [mask-image:radial-gradient(ellipse_at_top,black_35%,transparent_80%)]"></div>
        <div class="absolute -top-40 left-1/2 -translate-x-1/2 h-[30rem] w-[58rem] rounded-full bg-gradient-to-tr from-indigo-500/20 via-violet-500/15 to-cyan-400/15 blur-3xl dark:from-indigo-600/25 dark:via-violet-600/20 dark:to-cyan-500/15"></div>
        <div class="absolute top-[42%] -right-32 h-96 w-96 rounded-full bg-violet-500/10 blur-3xl dark:bg-violet-600/10"></div>
        <div class="absolute bottom-0 -left-32 h-80 w-80 rounded-full bg-indigo-500/10 blur-3xl dark:bg-cyan-500/10"></div>
    </div>

    {{-- Sticky Glassmorphic Header --}}
    <header class="sticky top-0 z-40 border-b border-slate-200/80 dark:border-white/10 bg-white/75 dark:bg-[#070B14]/75 backdrop-blur-xl">
        <nav class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="group flex items-center gap-3 focus:outline-none">
                <span class="relative flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 via-violet-500 to-cyan-500 text-white font-bold text-sm shadow-md shadow-indigo-500/25 transition-transform duration-200 group-hover:scale-105">
                    AP
                </span>
                <div class="leading-tight">
                    <span class="block font-semibold text-sm sm:text-base tracking-tight text-slate-900 dark:text-white">
                        Anggoro Prasetyo
                    </span>
                    <span class="hidden sm:block text-[11px] font-medium text-slate-500 dark:text-slate-400">
                        Laravel &amp; Full-Stack Dev
                    </span>
                </div>
            </a>

            {{-- Desktop Links --}}
            <div class="hidden md:flex items-center gap-1 rounded-full border border-slate-200/80 dark:border-white/10 bg-slate-100/70 dark:bg-white/[0.04] p-1 text-sm">
                <a href="{{ route('home') }}"
                   class="px-4 py-1.5 rounded-full font-medium transition {{ request()->routeIs('home') ? 'bg-white dark:bg-white/10 text-indigo-600 dark:text-white shadow-sm' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white' }}">
                    Beranda
                </a>
                <a href="{{ route('projects.index') }}"
                   class="px-4 py-1.5 rounded-full font-medium transition {{ request()->routeIs('projects.*') ? 'bg-white dark:bg-white/10 text-indigo-600 dark:text-white shadow-sm' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white' }}">
                    Proyek
                </a>
                <a href="{{ route('home') }}#keahlian"
                   class="px-4 py-1.5 rounded-full font-medium text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white transition">
                    Keahlian
                </a>
                <a href="{{ route('home') }}#kontak"
                   class="px-4 py-1.5 rounded-full font-medium text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white transition">
                    Kontak
                </a>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-2">
                <button type="button"
                        data-theme-toggle
                        aria-label="Ubah tema tampilan"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 dark:border-white/10 bg-white/80 dark:bg-white/[0.05] text-slate-600 dark:text-slate-300 hover:border-indigo-400/60 hover:text-indigo-600 dark:hover:text-indigo-300 transition cursor-pointer">
                    <svg data-theme-icon="sun" class="hidden h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                    <svg data-theme-icon="moon" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                    </svg>
                </button>

                <a href="{{ route('home') }}#kontak"
                   class="hidden sm:inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-2 text-xs sm:text-sm font-semibold text-white shadow-md shadow-indigo-500/20 hover:from-indigo-500 hover:to-violet-500 transition">
                    <span>Diskusi Proyek</span>
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>

                <button type="button"
                        data-mobile-menu-toggle
                        aria-expanded="false"
                        aria-label="Buka menu navigasi"
                        class="md:hidden inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 dark:border-white/10 bg-white/80 dark:bg-white/[0.05] text-slate-700 dark:text-slate-200 cursor-pointer">
                    <svg data-menu-icon="open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg data-menu-icon="close" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </nav>

        {{-- Mobile Menu --}}
        <div data-mobile-menu class="hidden md:hidden border-t border-slate-200/80 dark:border-white/10 bg-white/95 dark:bg-[#070B14]/95 backdrop-blur-xl px-4 py-3 space-y-1 text-sm">
            <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 font-medium {{ request()->routeIs('home') ? 'bg-indigo-50 dark:bg-indigo-500/15 text-indigo-600 dark:text-indigo-300' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5' }}">Beranda</a>
            <a href="{{ route('projects.index') }}" class="block rounded-lg px-3 py-2 font-medium {{ request()->routeIs('projects.*') ? 'bg-indigo-50 dark:bg-indigo-500/15 text-indigo-600 dark:text-indigo-300' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5' }}">Proyek</a>
            <a href="{{ route('home') }}#keahlian" class="block rounded-lg px-3 py-2 font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5">Keahlian</a>
            <a href="{{ route('home') }}#kontak" class="block rounded-lg px-3 py-2 font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5">Kontak</a>
        </div>
    </header>

    <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    <footer class="mt-24 border-t border-slate-200/80 dark:border-white/10 bg-white/50 dark:bg-white/[0.02] backdrop-blur-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500 dark:text-slate-400">
            <div class="flex items-center gap-2.5">
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-500 to-violet-600 text-[11px] font-bold text-white">NK</span>
                <span>© {{ date('Y') }} <strong class="font-semibold text-slate-700 dark:text-slate-200">Anggoro Prasetyo</strong>. Dibuat dengan Laravel &amp; Tailwind CSS.</span>
            </div>
            <div class="flex items-center gap-5">
                <a href="{{ route('home') }}" class="hover:text-indigo-600 dark:hover:text-indigo-300 transition">Beranda</a>
                <a href="{{ route('projects.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-300 transition">Proyek</a>
                <a href="{{ route('home') }}#kontak" class="hover:text-indigo-600 dark:hover:text-indigo-300 transition">Kontak</a>
            </div>
        </div>
    </footer>
</body>
</html>
