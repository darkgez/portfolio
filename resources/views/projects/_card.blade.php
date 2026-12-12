@php
    $techItems = collect(explode(',', $project->tech_stack ?? ''))
        ->map(fn ($item) => trim($item))
        ->filter()
        ->take(4);
@endphp

<a href="{{ route('projects.show', $project) }}"
   class="group reveal relative flex flex-col rounded-2xl border border-slate-200/90 dark:border-white/10 bg-white/85 dark:bg-white/[0.03] backdrop-blur-md overflow-hidden transition-all duration-300 hover:-translate-y-1.5 hover:border-indigo-500/50 dark:hover:border-indigo-400/40 hover:shadow-xl hover:shadow-indigo-500/10">
    <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100 dark:bg-[#0D1322]">
        @if ($project->image)
            <img src="{{ asset('storage/'.$project->image) }}"
                 alt="{{ $project->title }}"
                 class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-slate-950/50 via-transparent to-transparent opacity-60"></div>
        @else
            <div class="relative flex h-full w-full flex-col justify-between p-5 bg-gradient-to-br from-indigo-600/20 via-violet-600/15 to-cyan-500/20 dark:from-indigo-500/20 dark:via-violet-500/15 dark:to-cyan-500/15">
                <div class="absolute inset-0 bg-grid-pattern opacity-60"></div>
                <div class="relative flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-rose-400/80"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-amber-400/80"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-400/80"></span>
                    </div>
                    <span class="rounded-md border border-slate-300/60 dark:border-white/15 bg-white/60 dark:bg-white/5 px-2 py-0.5 font-mono text-[10px] text-slate-600 dark:text-slate-300">
                        /{{ $project->slug }}
                    </span>
                </div>
                <div class="relative">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 text-sm font-bold text-white shadow-lg shadow-indigo-500/25">
                        {{ Str::upper(Str::substr($project->title, 0, 2)) }}
                    </span>
                </div>
            </div>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-5 sm:p-6">
        <h3 class="text-lg font-semibold tracking-tight text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-300 transition-colors">
            {{ $project->title }}
        </h3>

        <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400 line-clamp-3">
            {{ Str::limit($project->description, 110) }}
        </p>

        @if ($techItems->isNotEmpty())
            <div class="mt-4 flex flex-wrap gap-1.5">
                @foreach ($techItems as $tech)
                    <span class="inline-flex items-center rounded-md border border-indigo-200/70 dark:border-indigo-400/20 bg-indigo-50/80 dark:bg-indigo-500/10 px-2.5 py-0.5 text-[11px] font-medium text-indigo-700 dark:text-indigo-300">
                        {{ $tech }}
                    </span>
                @endforeach
            </div>
        @endif

        <div class="mt-auto pt-5">
            <div class="flex items-center justify-between border-t border-slate-200/70 dark:border-white/10 pt-3.5 text-xs font-semibold text-slate-500 dark:text-slate-400 group-hover:text-indigo-600 dark:group-hover:text-indigo-300 transition-colors">
                <span>Lihat Detail Proyek</span>
                <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </div>
        </div>
    </div>
</a>
