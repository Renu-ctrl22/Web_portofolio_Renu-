@extends('layouts.app')

@section('content')
    <main class="flex-grow flex flex-col items-center justify-center px-6 py-16 md:py-24">
        <div class="max-w-4xl w-full grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
            <!-- Left Side: Content & Socials -->
            <div class="flex flex-col space-y-8">
                <div>
                    <h1 class="text-slate-100 text-4xl md:text-6xl font-extrabold leading-tight tracking-tight mb-6">
                    Mari, wujudkan ide <span class="text-primary">digital</span> Anda.
                    </h1>
                    <p class="text-slate-400 text-lg max-w-md">
                        Saya terbuka untuk peluang kolaborasi, proyek freelance, maupun pengembangan website untuk bisnis Anda. 
                        Jika Anda memiliki ide, proyek, atau kebutuhan pengembangan web, jangan ragu untuk menghubungi saya. Saya akan merespons pesan Anda secepat mungkin.
                    </p>
                </div>
                <div class="flex flex-col space-y-4">
                    <h3 class="text-slate-100 text-sm font-bold uppercase tracking-widest">Connect with me</h3>
                    <div class="flex gap-4">
                        <a class="w-12 h-12 rounded-xl bg-primary/10 border border-primary/30 flex items-center justify-center text-primary hover:bg-primary hover:text-white transition-all duration-300"
                            href="https://github.com/Renu-ctrl22">
                            <span class="material-symbols-outlined">hub</span>
                        </a>
                        <a class="w-12 h-12 rounded-xl bg-primary/10 border border-primary/30 flex items-center justify-center text-primary hover:bg-primary hover:text-white transition-all duration-300"
                            href="mailto:ryodafly@gmail.com">
                            <span class="material-symbols-outlined">mail</span>
                        </a>
                        <a class="w-12 h-12 rounded-xl bg-primary/10 border border-primary/30 flex items-center justify-center text-primary hover:bg-primary hover:text-white transition-all duration-300"
                            href="#">
                            <span class="material-symbols-outlined">call</span>
                        </a>
                    </div>
                </div>
                <div class="pt-8 border-t border-primary/10 flex flex-col space-y-3">
                    <div class="flex items-center gap-3 text-slate-400">
                        <span class="material-symbols-outlined text-primary">mail</span>
                        <span>ryodafly@gmail.com</span>
                    </div>
                    <div class="flex items-center gap-3 text-slate-400">
                        <span class="material-symbols-outlined text-primary">location_on</span>
                        <span>Kebumen, Jawa Tengah, Indonesia</span>
                    </div>
                </div>
            </div>
            <!-- Right Side: Contact Form -->
            <div class="bg-background-dark/40 backdrop-blur-sm border border-primary/10 p-8 md:p-10 rounded-2xl shadow-2xl">
                <form action="#" class="flex flex-col gap-6">
                    <div class="space-y-2">
                        <label class="text-slate-300 text-sm font-medium ml-1">Full Name</label>
                        <input
                            class="w-full bg-primary/5 border border-primary/20 rounded-xl px-4 py-4 text-slate-100 placeholder:text-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all"
                            placeholder="Yoda" type="text" />
                    </div>
                    <div class="space-y-2">
                        <label class="text-slate-300 text-sm font-medium ml-1">Email Address</label>
                        <input
                            class="w-full bg-primary/5 border border-primary/20 rounded-xl px-4 py-4 text-slate-100 placeholder:text-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all"
                            placeholder="john@example.com" type="email" />
                    </div>
                    <div class="space-y-2">
                        <label class="text-slate-300 text-sm font-medium ml-1">Message</label>
                        <textarea
                            class="w-full bg-primary/5 border border-primary/20 rounded-xl px-4 py-4 text-slate-100 placeholder:text-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all resize-none"
                            placeholder="Ceritakan secara singkat mengenai proyek atau ide yang ingin Anda kembangkan...." rows="5"></textarea>
                    </div>
                    <button
                        class="w-full bg-primary text-white font-bold py-4 rounded-xl transition-all duration-300 maroon-glow flex items-center justify-center gap-2 group"
                        type="submit">
                        <span>Send Message</span>
                        <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">send</span>
                    </button>
                </form>
            </div>
        </div>
    </main>

    <style>
        .maroon-glow:hover {
            box-shadow: 0 0 20px rgba(128, 0, 0, 0.6);
        }
    </style>
@endsection