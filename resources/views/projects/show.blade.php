@extends('layouts.app')
@section('title', $project->title . ' — Nama Kamu')

@section('content')
@php
    $techItems = collect(explode(',', $project->tech_stack ?? ''))
        ->map(fn ($item) => trim($item))
        ->filter();
@endphp

<article class="max-w-4xl mx-auto py-10 sm:py-14">
    {{-- Breadcrumb & Back --}}
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
            <a href="{{ route('home') }}" class="hover:text-indigo-600 dark:hover:text-indigo-300 transition">Beranda</a>
            <span>/</span>
            <a href="{{ route('projects.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-300 transition">Proyek</a>
            <span>/</span>
            <span class="text-slate-800 dark:text-slate-200 truncate max-w-[12rem] sm:max-w-xs">{{ $project->title }}</span>
        </nav>

        <a href="{{ route('projects.index') }}"
           class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 dark:border-white/10 bg-white/80 dark:bg-white/[0.04] px-3 py-1.5 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:border-indigo-400/50 hover:text-indigo-600 dark:hover:text-white transition">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            <span>Semua Proyek</span>
        </a>
    </div>

    {{-- Header --}}
    <header class="space-y-5">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight text-slate-900 dark:text-white leading-tight">
            {{ $project->title }}
        </h1>

        @if ($techItems->isNotEmpty())
            <div class="flex flex-wrap gap-2">
                @foreach ($techItems as $tech)
                    <span class="inline-flex items-center rounded-lg border border-indigo-200/80 dark:border-indigo-400/25 bg-indigo-50/90 dark:bg-indigo-500/10 px-3 py-1 text-xs font-semibold text-indigo-700 dark:text-indigo-300">
                        {{ $tech }}
                    </span>
                @endforeach
            </div>
        @endif

        @if ($project->demo_url || $project->repo_url)
            <div class="flex flex-wrap items-center gap-3 pt-1">
                @if ($project->demo_url)
                    <a href="{{ $project->demo_url }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 hover:from-indigo-500 hover:to-violet-500 transition">
                        <span>Live Demo</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                        </svg>
                    </a>
                @endif

                @if ($project->repo_url)
                    <a href="{{ $project->repo_url }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 rounded-xl border border-slate-300 dark:border-white/15 bg-white/80 dark:bg-white/[0.04] px-5 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:border-indigo-400/60 hover:text-indigo-600 dark:hover:text-white transition">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0 1 12 6.844a9.59 9.59 0 0 1 2.504.337c1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.02 10.02 0 0 0 22 12.017C22 6.484 17.522 2 12 2Z" clip-rule="evenodd" />
                        </svg>
                        <span>Source Code</span>
                    </a>
                @endif
            </div>
        @endif
    </header>

    {{-- Media Showcase --}}
    @if ($project->image)
        <div class="mt-8 overflow-hidden rounded-2xl border border-slate-200/90 dark:border-white/10 bg-white/70 dark:bg-white/[0.03] shadow-2xl shadow-slate-200/50 dark:shadow-none">
            <img src="{{ asset('storage/'.$project->image) }}"
                 alt="{{ $project->title }}"
                 class="w-full max-h-[30rem] object-cover">
        </div>
    @else
        <div class="mt-8 relative overflow-hidden rounded-2xl border border-slate-200/90 dark:border-white/10 bg-gradient-to-br from-indigo-600/20 via-violet-600/15 to-cyan-500/20 p-8 sm:p-12">
            <div class="absolute inset-0 bg-grid-pattern opacity-60"></div>
            <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 text-xl font-bold text-white shadow-lg shadow-indigo-500/25">
                        {{ Str::upper(Str::substr($project->title, 0, 2)) }}
                    </span>
                    <div>
                        <p class="font-mono text-xs text-indigo-600 dark:text-indigo-300">/{{ $project->slug }}</p>
                        <p class="text-lg font-semibold text-slate-900 dark:text-white">{{ $project->title }}</p>
                    </div>
                </div>
                <span class="self-start sm:self-auto rounded-full border border-white/20 bg-white/50 dark:bg-white/5 px-3 py-1 font-mono text-xs text-slate-600 dark:text-slate-300">
                    Project Showcase
                </span>
            </div>
        </div>
    @endif

    {{-- Description --}}
    <div class="mt-8 rounded-2xl border border-slate-200/90 dark:border-white/10 bg-white/80 dark:bg-white/[0.03] backdrop-blur-md p-6 sm:p-8">
        <h2 class="text-sm font-semibold uppercase tracking-wider text-indigo-600 dark:text-indigo-400 mb-3">
            Tentang Proyek
        </h2>
        <div class="text-base leading-relaxed text-slate-700 dark:text-slate-300 whitespace-pre-line">{{ $project->description }}</div>
    </div>

    {{-- Bottom CTA --}}
    <div class="mt-10 rounded-2xl border border-indigo-200/80 dark:border-indigo-400/20 bg-gradient-to-r from-indigo-500/10 via-violet-500/10 to-cyan-500/10 p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">Tertarik membuat proyek serupa?</h3>
            <p class="text-sm text-slate-600 dark:text-slate-300 mt-1">Mari diskusikan kebutuhan aplikasi atau website Anda.</p>
        </div>
        <a href="{{ route('home') }}#kontak"
           class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-indigo-500/20 hover:from-indigo-500 hover:to-violet-500 transition">
            <span>Hubungi Saya</span>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </div>
</article>
@endsection
