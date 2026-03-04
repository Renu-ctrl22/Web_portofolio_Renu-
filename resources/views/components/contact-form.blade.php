<main class="mx-auto w-full max-w-5xl flex-1 px-6 py-12 md:py-20 relative z-10">
    <!-- Profile Section -->
    <section class="flex flex-col gap-12 md:flex-row md:items-start lg:gap-20">
        <div class="relative w-full max-w-[320px] shrink-0 self-center md:self-start">
            <div
                class="aspect-square overflow-hidden rounded-2xl bg-zinc-900 shadow-2xl shadow-primary/20 ring-1 ring-white/10">
                <img alt="Professional portrait of Muhamad Renu Yodafly"
                    class="h-full w-full object-cover grayscale hover:grayscale-0 transition-all duration-500"
                    src="{{ asset('assets/images/profil.jpeg') }}" />
            </div>
            <div
                class="absolute -bottom-4 -right-4 flex h-12 w-12 items-center justify-center rounded-full bg-primary text-white shadow-lg">
                <span class="material-symbols-outlined">code</span>
            </div>
        </div>
        <div class="flex flex-col space-y-6">
            <div>
                <h2 class="text-4xl font-bold tracking-tight text-white md:text-5xl">Muhamad Renu Yodafly <br /><span
                        class="text-primary text-3xl md:text-4xl">Junior Web Developer</span></h2>
                <p class="mt-4 text-lg text-slate-400 leading-relaxed">
                    Saya adalah Mahasiswa S1 Informatika di Universitas Amikom Yogyakarta dengan fokus pada pengembangan
                    web.
                    Pendekatan saya menggabungkan ketelitian teknis dan desain yang berpusat pada pengguna untuk
                    menciptakan
                    solusi digital yang memecahkan masalah dunia nyata.
                </p>
            </div>
            <div class="flex flex-col gap-3 border-l-2 border-primary/30 pl-6">
                <p class="text-base text-slate-300">
                    Saat ini sedang belajar dan menjembatani antara struktur data dan pengalaman pengguna yang luar
                    biasa.
                    Berbasis di Yogyakarta, Indonesia.
                </p>
                <div class="flex gap-4 pt-2">
                    <span
                        class="material-symbols-outlined text-slate-500 hover:text-primary cursor-pointer transition-colors">share</span>
                    <span
                        class="material-symbols-outlined text-slate-500 hover:text-primary cursor-pointer transition-colors">link</span>
                    <a href="mailto:renu@example.com"><span
                            class="material-symbols-outlined text-slate-500 hover:text-primary cursor-pointer transition-colors">alternate_email</span></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Divider -->
    <hr class="my-16 border-zinc-800" />

    <!-- Tech Stack Section -->
    <section>
        <div class="mb-10 flex items-center gap-4">
            <h3 class="text-2xl font-bold text-white">Tech Stack</h3>
            <div class="h-[1px] flex-1 bg-zinc-800"></div>
        </div>
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
            <div
                class="group flex flex-col items-center justify-center gap-3 rounded-xl border border-zinc-800 bg-zinc-900/50 p-6 transition-all hover:border-primary/50 hover:bg-zinc-900">
                <span
                    class="material-symbols-outlined text-3xl text-primary transition-transform group-hover:scale-110">javascript</span>
                <span class="text-sm font-medium text-slate-400">JavaScript</span>
            </div>
            <div
                class="group flex flex-col items-center justify-center gap-3 rounded-xl border border-zinc-800 bg-zinc-900/50 p-6 transition-all hover:border-primary/50 hover:bg-zinc-900">
                <span
                    class="material-symbols-outlined text-3xl text-primary transition-transform group-hover:scale-110">html</span>
                <span class="text-sm font-medium text-slate-400">TypeScript</span>
            </div>
            <div
                class="group flex flex-col items-center justify-center gap-3 rounded-xl border border-zinc-800 bg-zinc-900/50 p-6 transition-all hover:border-primary/50 hover:bg-zinc-900">
                <span
                    class="material-symbols-outlined text-3xl text-primary transition-transform group-hover:scale-110">data_object</span>
                <span class="text-sm font-medium text-slate-400">React</span>
            </div>
            <div
                class="group flex flex-col items-center justify-center gap-3 rounded-xl border border-zinc-800 bg-zinc-900/50 p-6 transition-all hover:border-primary/50 hover:bg-zinc-900">
                <span
                    class="material-symbols-outlined text-3xl text-primary transition-transform group-hover:scale-110">database</span>
                <span class="text-sm font-medium text-slate-400">PostgreSQL</span>
            </div>
            <div
                class="group flex flex-col items-center justify-center gap-3 rounded-xl border border-zinc-800 bg-zinc-900/50 p-6 transition-all hover:border-primary/50 hover:bg-zinc-900">
                <span
                    class="material-symbols-outlined text-3xl text-primary transition-transform group-hover:scale-110">css</span>
                <span class="text-sm font-medium text-slate-400">Tailwind</span>
            </div>
            <div
                class="group flex flex-col items-center justify-center gap-3 rounded-xl border border-zinc-800 bg-zinc-900/50 p-6 transition-all hover:border-primary/50 hover:bg-zinc-900">
                <span
                    class="material-symbols-outlined text-3xl text-primary transition-transform group-hover:scale-110">terminal</span>
                <span class="text-sm font-medium text-slate-400">Node.js</span>
            </div>
        </div>
    </section>

    <!-- Education Section -->
    <section class="mt-20">
        <div class="mb-10 flex items-center gap-4">
            <h3 class="text-2xl font-bold text-white">Education</h3>
            <div class="h-[1px] flex-1 bg-zinc-800"></div>
        </div>
        <div class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900/30 p-8 backdrop-blur-sm">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex gap-6">
                    <div
                        class="flex h-16 w-16 shrink-0 items-center justify-center rounded-xl bg-primary/10 border border-primary/20">
                        <span class="material-symbols-outlined text-3xl text-primary">school</span>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-white">Mahasiswa S1 Informatika</h4>
                        <p class="text-slate-400">Universitas Amikom Yogyakarta • 2025 — Sekarang</p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <span class="rounded-full bg-zinc-800 px-3 py-1 text-xs font-medium text-slate-300">Web
                                Development</span>
                            <span class="rounded-full bg-zinc-800 px-3 py-1 text-xs font-medium text-slate-300">UI/UX
                                Design</span>
                            <span class="rounded-full bg-zinc-800 px-3 py-1 text-xs font-medium text-slate-300">Software
                                Engineering</span>
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-sm font-bold uppercase tracking-widest text-primary">Active Status</span>
                </div>
            </div>
        </div>
    </section>
</main>