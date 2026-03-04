<header
    class="sticky top-0 z-50 w-full border-b border-primary/20 bg-background-dark/80 backdrop-blur-md px-6 md:px-20 py-4">
    <div class="mx-auto flex max-w-7xl items-center justify-between">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-3xl">terminal</span>
            <span class="text-xl font-black tracking-tighter text-slate-100 uppercase">Portfolio</span>
        </div>
        <nav class="hidden md:flex items-center gap-10">
            <a class="text-sm font-medium hover:text-primary transition-colors" href="{{ url('/') }}">Home</a>
            <a class="text-sm font-medium hover:text-primary transition-colors"
                href="{{ url('/#projects') }}">Projects</a>
            <a class="text-sm font-medium hover:text-primary transition-colors" href="{{ url('/#skills') }}">Skills</a>
            <a class="text-sm font-medium hover:text-primary transition-colors" href="{{ url('/contact') }}">Contact</a>
        </nav>
        <button
            class="bg-primary hover:bg-primary/90 text-white px-6 py-2 rounded-lg text-sm font-bold transition-all glow-button">
            Hire Me
        </button>
    </div>
</header>