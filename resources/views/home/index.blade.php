@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="flex min-h-[70vh] flex-col items-center justify-center px-6 py-20 text-center">
        <div class="max-w-4xl space-y-8">
            <h1 class="text-5xl md:text-7xl font-black tracking-tight text-white leading-[1.1]">
                Web Developer &amp; <br /><span class=>Informatics
                    Student</span>
            </h1>
            <p class="mx-auto max-w-2xl text-lg md:text-xl text-slate-400 font-light leading-relaxed">
                Building modern digital experiences through clean, maintainable code and strong problem-solving skills. As a
                Junior Web Developer, I focus on developing responsive,
                user-friendly, and efficient web applications while continuously learning and improving my technical
                expertise.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
                <a href="#projects"
                    class="w-full sm:w-auto bg-primary text-white px-8 py-4 rounded-xl font-bold text-lg transition-all glow-button hover:scale-105 active:scale-95 inline-block">
                    View Projects
                </a>
                <a href="{{ url('/about') }}"
                    class="w-full sm:w-auto border-2 border-primary text-primary hover:bg-primary/10 px-8 py-4 rounded-xl font-bold text-lg transition-all active:scale-95 inline-block">
                    About Me
                </a>
            </div>
        </div>
    </section>

    <!-- Skills Grid -->
    <section id="skills" class="mx-auto max-w-7xl px-6 py-20">
        <div class="flex items-center gap-4 mb-12">
            <div class="h-px flex-1 bg-primary/20"></div>
            <h2 class="text-sm font-bold uppercase tracking-[0.3em] text-primary">Technical Expertise</h2>
            <div class="h-px flex-1 bg-primary/20"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Frontend -->
            <div
                class="group relative overflow-hidden rounded-2xl border border-primary/10 bg-card-dark p-8 transition-all hover:border-primary/40">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary">
                    <span class="material-symbols-outlined text-3xl">code</span>
                </div>
                <h3 class="mb-3 text-xl font-bold text-white">Frontend Development</h3>
                <p class="text-sm leading-relaxed text-slate-400">

                    Mengembangkan antarmuka pengguna yang responsif, interaktif, dan berkinerja tinggi menggunakan framework
                    modern seperti React, Vue, dan Tailwind CSS
                    dengan pendekatan yang terstruktur dan berorientasi pada pengalaman pengguna. CSS.
                </p>
            </div>
            <!-- Backend -->
            <div
                class="group relative overflow-hidden rounded-2xl border border-primary/10 bg-card-dark p-8 transition-all hover:border-primary/40">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary">
                    <span class="material-symbols-outlined text-3xl">database</span>
                </div>
                <h3 class="mb-3 text-xl font-bold text-white">Backend Systems</h3>
                <p class="text-sm leading-relaxed text-slate-400">
                    Membangun sistem backend yang robust dan scalable dengan implementasi API
                    yang terstruktur serta desain database yang efisien menggunakan Node.js, Python, dan PostgreSQL.
                </p>
            </div>
            <!-- Tools -->
            <div
                class="group relative overflow-hidden rounded-2xl border border-primary/10 bg-card-dark p-8 transition-all hover:border-primary/40">
                <div class="mb-6 inline-flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary">
                    <span class="material-symbols-outlined text-3xl">handyman</span>
                </div>
                <h3 class="mb-3 text-xl font-bold text-white">Tools &amp; DevOps</h3>
                <p class="text-sm leading-relaxed text-slate-400">
                    Mengoptimalkan alur kerja pengembangan melalui penggunaan Git, Docker, AWS, serta penerapan praktik
                    CI/CD modern untuk memastikan proses deployment yang efisien,
                    terotomatisasi, dan andal.
                </p>
            </div>
        </div>
    </section>

    <!-- React Services Section -->
    <div id="react-home-root"></div>
@endsection