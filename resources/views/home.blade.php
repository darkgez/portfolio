@extends('layouts.app')

@section('content')
{{-- Hero Section --}}
<section class="py-14 sm:py-20 lg:py-24">
    <div class="grid items-center gap-12 lg:grid-cols-12">
        <div class="lg:col-span-7 space-y-6">
            <div class="inline-flex items-center gap-2 rounded-full border border-indigo-200 dark:border-indigo-400/25 bg-indigo-50/80 dark:bg-indigo-500/10 px-3.5 py-1.5 text-xs font-medium text-indigo-700 dark:text-indigo-300">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                <span>Tersedia untuk proyek freelance &amp; kolaborasi</span>
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-slate-900 dark:text-white leading-[1.1]">
                Halo, saya
                <span class="bg-gradient-to-r from-indigo-500 via-violet-500 to-cyan-400 bg-clip-text text-transparent">
                    Anggoro Prasetyo
                </span>
            </h1>

            <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 max-w-2xl leading-relaxed">
                Web developer yang fokus membangun aplikasi web modern, cepat, dan terstruktur dengan
                <span class="font-semibold text-slate-800 dark:text-white">Laravel</span>,
                <span class="font-semibold text-slate-800 dark:text-white">Filament</span>, dan
                <span class="font-semibold text-slate-800 dark:text-white">Tailwind CSS</span>.
            </p>

            <div class="flex flex-wrap items-center gap-3 pt-2">
                <a href="{{ route('projects.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 hover:from-indigo-500 hover:to-violet-500 transition">
                    <span>Jelajahi Proyek</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>

                <a href="#kontak"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-300 dark:border-white/15 bg-white/80 dark:bg-white/[0.04] px-6 py-3 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:border-indigo-400/60 hover:text-indigo-600 dark:hover:text-white transition">
                    <span>Hubungi Saya</span>
                </a>
            </div>

            <div class="grid grid-cols-3 gap-4 pt-6 border-t border-slate-200/80 dark:border-white/10 max-w-md">
                <div>
                    <p class="text-2xl font-bold text-slate-900 dark:text-white">Laravel</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Backend &amp; API</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-900 dark:text-white">Filament</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Admin Panel</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-slate-900 dark:text-white">Tailwind</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Modern UI/UX</p>
                </div>
            </div>
        </div>

        {{-- Visual Code / Profile Showcase Card --}}
        <div class="lg:col-span-5">
            <div class="relative">
                <div aria-hidden="true" class="absolute -inset-1 rounded-3xl bg-gradient-to-tr from-indigo-500/30 via-violet-500/20 to-cyan-400/30 blur-xl opacity-75"></div>
                <div class="relative rounded-2xl border border-slate-200/90 dark:border-white/15 bg-slate-900 text-slate-100 shadow-2xl overflow-hidden">
                    <div class="flex items-center justify-between border-b border-white/10 bg-white/[0.04] px-4 py-3">
                        <div class="flex items-center gap-2">
                            <span class="h-3 w-3 rounded-full bg-rose-500/90"></span>
                            <span class="h-3 w-3 rounded-full bg-amber-400/90"></span>
                            <span class="h-3 w-3 rounded-full bg-emerald-400/90"></span>
                        </div>
                        <span class="font-mono text-xs text-slate-400">PortfolioProfile.php</span>
                        <span class="rounded bg-indigo-500/20 px-2 py-0.5 font-mono text-[10px] text-indigo-300">PHP 8</span>
                    </div>

                    <div class="p-5 sm:p-6 font-mono text-xs sm:text-sm leading-relaxed overflow-x-auto">
                        <p class="text-slate-500">// Ringkasan keahlian &amp; fokus kerja</p>
                        <p class="mt-2"><span class="text-violet-400">return</span> [</p>
                        <p class="pl-4"><span class="text-cyan-300">'role'</span> <span class="text-slate-400">=&gt;</span> <span class="text-emerald-300">'Full-Stack Web Developer'</span>,</p>
                        <p class="pl-4"><span class="text-cyan-300">'framework'</span> <span class="text-slate-400">=&gt;</span> <span class="text-emerald-300">'Laravel &amp; Filament'</span>,</p>
                        <p class="pl-4"><span class="text-cyan-300">'styling'</span> <span class="text-slate-400">=&gt;</span> <span class="text-emerald-300">'Tailwind CSS'</span>,</p>
                        <p class="pl-4"><span class="text-cyan-300">'database'</span> <span class="text-slate-400">=&gt;</span> <span class="text-emerald-300">'MySQL / PostgreSQL'</span>,</p>
                        <p class="pl-4"><span class="text-cyan-300">'focus'</span> <span class="text-slate-400">=&gt;</span> [</p>
                        <p class="pl-8"><span class="text-amber-300">'Clean Architecture'</span>,</p>
                        <p class="pl-8"><span class="text-amber-300">'Fast &amp; Responsive UI'</span>,</p>
                        <p class="pl-4">],</p>
                        <p>];</p>
                    </div>

                    <div class="border-t border-white/10 bg-white/[0.03] px-5 py-3.5 flex items-center justify-between text-xs text-slate-300">
                        <span class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                            Siap membangun aplikasi Anda
                        </span>
                        <a href="#kontak" class="text-indigo-300 hover:text-indigo-200 font-medium">Kirim Pesan →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Tech Stack / Keahlian --}}
<section id="keahlian" class="reveal py-10">
    <div class="rounded-2xl border border-slate-200/90 dark:border-white/10 bg-white/75 dark:bg-white/[0.03] backdrop-blur-md p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Teknologi</p>
                <h2 class="mt-1 text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">Stack &amp; Keahlian Utama</h2>
            </div>
            <p class="text-sm text-slate-500 dark:text-slate-400 max-w-md">
                Tools andalan untuk merancang sistem backend yang andal serta antarmuka yang nyaman digunakan.
            </p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            @foreach ([
                ['name' => 'Laravel', 'desc' => 'Backend Framework'],
                ['name' => 'PHP 8', 'desc' => 'Modern Server Logic'],
                ['name' => 'Filament', 'desc' => 'Admin & CRUD Panel'],
                ['name' => 'Tailwind CSS', 'desc' => 'UI Design System'],
                ['name' => 'MySQL', 'desc' => 'Relational Database'],
                ['name' => 'REST API', 'desc' => 'Integrasi Layanan'],
                ['name' => 'JavaScript', 'desc' => 'Interaktivitas Web'],
                ['name' => 'Git & Vite', 'desc' => 'Workflow & Build'],
            ] as $skill)
                <div class="rounded-xl border border-slate-200/80 dark:border-white/10 bg-slate-50/80 dark:bg-white/[0.02] px-4 py-3 transition hover:border-indigo-400/50 dark:hover:border-indigo-400/40">
                    <p class="font-semibold text-sm text-slate-900 dark:text-white">{{ $skill['name'] }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $skill['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Featured Projects --}}
<section id="proyek" class="py-14 sm:py-16">
    <div class="reveal flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Karya Pilihan</p>
            <h2 class="mt-1 text-2xl sm:text-3xl font-bold tracking-tight text-slate-900 dark:text-white">Proyek Terbaru</h2>
            <p class="mt-2 text-sm sm:text-base text-slate-600 dark:text-slate-400">
                Beberapa aplikasi dan sistem web yang telah saya kembangkan.
            </p>
        </div>
        <a href="{{ route('projects.index') }}"
           class="inline-flex items-center gap-1.5 text-sm font-semibold text-indigo-600 dark:text-indigo-300 hover:text-indigo-500 dark:hover:text-indigo-200 transition">
            <span>Lihat Semua Proyek</span>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </div>

    @if ($projects->isEmpty())
        <div class="reveal rounded-2xl border border-dashed border-slate-300 dark:border-white/15 bg-white/60 dark:bg-white/[0.02] p-10 text-center">
            <p class="text-base font-semibold text-slate-800 dark:text-slate-200">Belum ada proyek yang ditampilkan</p>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Tambahkan proyek melalui panel admin agar tampil di halaman ini.</p>
        </div>
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($projects as $project)
                @include('projects._card', ['project' => $project])
            @endforeach
        </div>
    @endif
</section>

{{-- Contact Section --}}
<section id="kontak" class="reveal py-12 sm:py-16">
    <div class="relative rounded-3xl border border-slate-200/90 dark:border-white/10 bg-white/80 dark:bg-white/[0.03] backdrop-blur-xl p-6 sm:p-10 lg:p-12 shadow-xl shadow-slate-200/40 dark:shadow-none overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute -top-24 -right-24 h-64 w-64 rounded-full bg-indigo-500/15 blur-3xl"></div>

        <div class="relative grid gap-10 lg:grid-cols-12 items-start">
            <div class="lg:col-span-5 space-y-5">
                <p class="text-xs font-semibold uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Kontak</p>
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900 dark:text-white">
                    Hubungi Saya
                </h2>
                <p class="text-sm sm:text-base leading-relaxed text-slate-600 dark:text-slate-300">
                    Punya ide aplikasi, butuh pengembangan sistem Laravel, atau ingin berkolaborasi? Kirim pesan melalui formulir di samping.
                </p>

                <div class="space-y-3 pt-2">
                    <div class="flex items-center gap-3 rounded-xl border border-slate-200/80 dark:border-white/10 bg-slate-50/80 dark:bg-white/[0.03] px-4 py-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-indigo-500/15 text-indigo-600 dark:text-indigo-300">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Email</p>
                            <p class="text-sm font-medium text-slate-800 dark:text-slate-200">angga.destiny94@gmail.com.com</p>
                        </div>
                    </div>

                    <a href="https://wa.me/6281996166061?text=Halo%2C%20saya%20tertarik%20untuk%20berdiskusi%20mengenai%20proyek."
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="Hubungi via WhatsApp"
                       class="group flex items-center justify-between gap-3 rounded-xl border border-slate-200/80 dark:border-white/10 bg-slate-50/80 dark:bg-white/[0.03] px-4 py-3 transition hover:border-emerald-500/50 dark:hover:border-emerald-400/40 hover:bg-emerald-500/[0.05]">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 transition-transform duration-200 group-hover:scale-105">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.96L0 24l6.3-1.65a11.86 11.86 0 0 0 5.76 1.47h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.44Zm-8.46 18.32h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.88 9.88 0 0 1-1.52-5.27c0-5.46 4.44-9.9 9.91-9.9 2.64 0 5.13 1.03 7 2.9a9.84 9.84 0 0 1 2.9 7c0 5.46-4.44 9.9-9.91 9.9Zm5.43-7.42c-.3-.15-1.76-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.8.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35Z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs text-slate-500 dark:text-slate-400">WhatsApp</p>
                                <p class="text-sm font-medium text-slate-800 dark:text-slate-200 group-hover:text-emerald-600 dark:group-hover:text-emerald-300 transition-colors">Chat langsung via WhatsApp</p>
                            </div>
                        </div>
                        <svg class="h-4 w-4 text-slate-400 group-hover:text-emerald-500 group-hover:translate-x-0.5 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                        </svg>
                    </a>

                    <div class="flex items-center gap-3 rounded-xl border border-slate-200/80 dark:border-white/10 bg-slate-50/80 dark:bg-white/[0.03] px-4 py-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-500/15 text-emerald-600 dark:text-emerald-300">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Waktu Respons</p>
                            <p class="text-sm font-medium text-slate-800 dark:text-slate-200">Biasanya dalam 24 jam</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                @if (session('success'))
                    <div class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-700 dark:text-emerald-300">
                        <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('contact') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="contact-name" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                                Nama
                            </label>
                            <input id="contact-name"
                                   type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   placeholder="Nama lengkap Anda"
                                   class="w-full rounded-xl border border-slate-300 dark:border-white/15 bg-white dark:bg-[#0B1120] px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
                            @error('name')
                                <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contact-email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                                Email
                            </label>
                            <input id="contact-email"
                                   type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   placeholder="nama@email.com"
                                   class="w-full rounded-xl border border-slate-300 dark:border-white/15 bg-white dark:bg-[#0B1120] px-4 py-2.5 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">
                            @error('email')
                                <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="contact-message" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300 mb-1.5">
                            Pesan
                        </label>
                        <textarea id="contact-message"
                                  name="message"
                                  rows="4"
                                  placeholder="Ceritakan singkat kebutuhan atau proyek Anda..."
                                  class="w-full rounded-xl border border-slate-300 dark:border-white/15 bg-white dark:bg-[#0B1120] px-4 py-3 text-sm text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/25 hover:from-indigo-500 hover:to-violet-500 transition cursor-pointer">
                        <span>Kirim Pesan</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
