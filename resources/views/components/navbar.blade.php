<header
    class="sticky top-0 z-50 w-full border-b border-primary/30 bg-black/70 backdrop-blur-md px-6 md:px-20 py-4 transition-all duration-300 shadow-[0_4px_30px_rgba(0,0,0,0.5)]">
    <div class="mx-auto flex max-w-7xl items-center justify-between">
        <div class="flex items-center gap-2">
            <span class="text-2xl font-black tracking-tighter text-white uppercase drop-shadow-md">Portofolio</span>
        </div>
        <!-- Mobile Menu Button -->
        <button class="md:hidden text-white hover:text-primary transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="lucide lucide-menu">
                <line x1="4" x2="20" y1="12" y2="12" />
                <line x1="4" x2="20" y1="6" y2="6" />
                <line x1="4" x2="20" y1="18" y2="18" />
            </svg>
        </button>
        <!-- Desktop Nav -->
        <nav class="hidden md:flex items-center gap-10">
            <a class="text-sm font-medium text-white/90 hover:text-primary transition-all relative group py-1"
                href="{{ url('/') }}">
                Home
                <span
                    class="absolute bottom-0 left-0 w-0 h-[2px] bg-primary transition-all duration-300 group-hover:w-full"></span>
            </a>
            <a class="text-sm font-medium text-white/90 hover:text-primary transition-all relative group py-1"
                href="{{ url('/about') }}">
                About
                <span
                    class="absolute bottom-0 left-0 w-0 h-[2px] bg-primary transition-all duration-300 group-hover:w-full"></span>
            </a>
            <a class="text-sm font-medium text-white/90 hover:text-primary transition-all relative group py-1"
                href="{{ url('/#projects') }}">
                Service
                <span
                    class="absolute bottom-0 left-0 w-0 h-[2px] bg-primary transition-all duration-300 group-hover:w-full"></span>
            </a>
            <a class="text-sm font-medium text-white/90 hover:text-primary transition-all relative group py-1"
                href="{{ url('/contact') }}">
                Contact
                <span
                    class="absolute bottom-0 left-0 w-0 h-[2px] bg-primary transition-all duration-300 group-hover:w-full"></span>
            </a>
        </nav>
    </div>
</header>