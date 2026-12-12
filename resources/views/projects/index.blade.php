@extends('layouts.app')
@section('title', 'Semua Proyek — Nama Kamu')

@section('content')
<section class="py-12 sm:py-16">
    <div class="mb-10 flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-slate-200/80 dark:border-white/10 pb-8">
        <div>
            <nav aria-label="Breadcrumb" class="mb-3 flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                <a href="{{ route('home') }}" class="hover:text-indigo-600 dark:hover:text-indigo-300 transition">Beranda</a>
                <span>/</span>
                <span class="text-slate-800 dark:text-slate-200">Proyek</span>
            </nav>
            <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900 dark:text-white">
                Semua Proyek
            </h1>
            <p class="mt-2 text-sm sm:text-base text-slate-600 dark:text-slate-400 max-w-2xl">
                Arsip lengkap proyek web, sistem informasi, dan eksperimen antarmuka yang pernah saya bangun.
            </p>
        </div>

        <div class="inline-flex items-center gap-2 self-start sm:self-auto rounded-full border border-slate-200 dark:border-white/10 bg-white/80 dark:bg-white/[0.04] px-4 py-1.5 text-xs font-semibold text-slate-700 dark:text-slate-300">
            <span class="h-2 w-2 rounded-full bg-indigo-500"></span>
            <span>{{ $projects->total() }} Proyek</span>
        </div>
    </div>

    @if ($projects->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-300 dark:border-white/15 bg-white/60 dark:bg-white/[0.02] p-12 text-center">
            <p class="text-base font-semibold text-slate-800 dark:text-slate-200">Belum ada proyek yang tersedia</p>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Silakan kembali lagi nanti atau tambahkan proyek dari dashboard admin.</p>
            <a href="{{ route('home') }}" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-500 transition">
                Kembali ke Beranda
            </a>
        </div>
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($projects as $project)
                @include('projects._card', ['project' => $project])
            @endforeach
        </div>

        @if ($projects->hasPages())
            <div class="mt-12">
                {{ $projects->links() }}
            </div>
        @endif
    @endif
</section>
@endsection
