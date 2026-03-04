@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="flex min-h-[70vh] flex-col items-center justify-center px-6 py-20 text-center">
        <div class="max-w-4xl space-y-8">
            <h1 class="text-5xl md:text-7xl font-black tracking-tight text-white leading-[1.1]">
                Web Developer &amp; <br />
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-red-400">Informatics
                    Student</span>
            </h1>
            <p class="mx-auto max-w-2xl text-lg md:text-xl text-slate-400 font-light leading-relaxed">
                Building digital experiences at the intersection of complex code and information science. I create
                functional, beautiful, and user-centric web applications with precision.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-4">
                <a href="#projects"
                    class="w-full sm:w-auto bg-primary text-white px-8 py-4 rounded-xl font-bold text-lg transition-all glow-button hover:scale-105 active:scale-95 inline-block">
                    View Projects
                </a>
                <a href="{{ url('/contact') }}"
                    class="w-full sm:w-auto border-2 border-primary text-primary hover:bg-primary/10 px-8 py-4 rounded-xl font-bold text-lg transition-all active:scale-95 inline-block">
                    Contact Me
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
                    Crafting responsive, high-performance interfaces using modern frameworks like React, Vue, and Tailwind
                    CSS.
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
                    Designing scalable APIs and database architectures with Node.js, Python, and PostgreSQL.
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
                    Optimizing workflow with Git, Docker, AWS, and modern CI/CD pipelines for seamless deployment.
                </p>
            </div>
        </div>
    </section>

    <!-- Featured Projects -->
    <section id="projects" class="bg-black/40 py-24">
        <div class="mx-auto max-w-7xl px-6">
            <div class="mb-16 flex items-end justify-between">
                <div>
                    <h2 class="text-4xl font-black text-white">Featured Projects</h2>
                    <p class="mt-2 text-slate-400">Selected work from my engineering journey.</p>
                </div>
                <a class="group flex items-center gap-2 text-sm font-bold text-primary" href="#">
                    All Projects
                    <span
                        class="material-symbols-outlined transition-transform group-hover:translate-x-1">arrow_forward</span>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Project 1 -->
                <div
                    class="project-card-glow group rounded-xl border border-primary/5 bg-background-dark overflow-hidden transition-all duration-300">
                    <div class="aspect-video w-full overflow-hidden">
                        <img class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110"
                            alt="Dark abstract code editor interface"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuApoxBRoKys3HB5QdfPQD-6jWFAcobyT_LB6G6Mz-fqR5Vx-pMb8I0CSuNLTcLix0coJXKRH88PoB65f94um81PJobSyAtQ9ELXZy1hH7RYB981q8tO2IH28R4GRg_lE8cggEaLFJ8O1sLg-Q7FVym3ghjduoXI0B0hX7WAO6IBbDSSLp8tnfaEzZ0UfcV19M3_vjmShxq88Vo2O3NaesaGtU2IQL82XuVu7pSMBbDDst66HjDDYGTvrU73oX5L4VaGZWwdQPKBlw8" />
                    </div>
                    <div class="p-6">
                        <div class="flex gap-2 mb-4">
                            <span
                                class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider bg-primary/20 text-primary rounded">React</span>
                            <span
                                class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider bg-primary/20 text-primary rounded">Node.js</span>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-2">Nexus Analytics Platform</h4>
                        <p class="text-sm text-slate-400 mb-6">Real-time data visualization dashboard for complex datasets.
                        </p>
                    </div>
                </div>
                <!-- Project 2 -->
                <div
                    class="project-card-glow group rounded-xl border border-primary/5 bg-background-dark overflow-hidden transition-all duration-300">
                    <div class="aspect-video w-full overflow-hidden">
                        <img class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110"
                            alt="Blue and red server rack lights"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCjNs9o0wP_MoExovjAmniHVPwBGvH_heoezxPdNfcLKq6XT08dWbRS4xxLnsQucSP05rkrOpNHn0uMvzsombHmKA3-JOy8DOeJf78A1VvjJjpQCUKdOFOzUu3UGB9-6ueqE2StmLu0t_UQMMvvxJWwIzEZ5zHp_vPHOJtHhfNwKpbZgWCVnGJl_8Xvck5n083HrccMR2WGSO9PaQFWJhTD0Kn6v_BDIbHIdlqm0TgA0R_Wrz53gwOVTr4m-cWHU17Wk4dU9dK31_Q" />
                    </div>
                    <div class="p-6">
                        <div class="flex gap-2 mb-4">
                            <span
                                class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider bg-primary/20 text-primary rounded">Python</span>
                            <span
                                class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider bg-primary/20 text-primary rounded">AWS</span>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-2">Quantum API Gateway</h4>
                        <p class="text-sm text-slate-400 mb-6">High-throughput microservices architecture with automated
                            scaling.</p>
                    </div>
                </div>
                <!-- Project 3 -->
                <div
                    class="project-card-glow group rounded-xl border border-primary/5 bg-background-dark overflow-hidden transition-all duration-300">
                    <div class="aspect-video w-full overflow-hidden">
                        <img class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110"
                            alt="MacBook on a desk with code"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAKqPgsEiSnThsgwDLm_Yarx6yAMKdhz2Oycq1EGnpktvZtCsXy07MmLToWUClQ0A0__mvFcbxnUeRGgiZjJOoyKQejcFNKABwlD2pupgMoyA9mPlRFCv6HrzAoKPQ0800JKqAw3l5Dq2UuFP9AFgElBaXU58iF9DQTZz1gjKXyvGLyWxdA6VkVVJ85Yy-2wJcVHBvOZkgGfsrNkH3AsMYkWbGPDZKwWJhdgRoTp1cSWP4KVfIx68b1GZV-kLtA1PrjifAZfGOfcZY" />
                    </div>
                    <div class="p-6">
                        <div class="flex gap-2 mb-4">
                            <span
                                class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider bg-primary/20 text-primary rounded">Next.js</span>
                            <span
                                class="px-2 py-1 text-[10px] font-bold uppercase tracking-wider bg-primary/20 text-primary rounded">Tailwind</span>
                        </div>
                        <h4 class="text-xl font-bold text-white mb-2">Portfolio Engine v2</h4>
                        <p class="text-sm text-slate-400 mb-6">A modular CMS system designed for digital creators.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection