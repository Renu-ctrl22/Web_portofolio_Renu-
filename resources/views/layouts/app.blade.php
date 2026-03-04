<!DOCTYPE html>
<html class="dark" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Portfolio - Web Developer</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#800000",
                        "background-light": "#f8f5f5",
                        "background-dark": "#0a0505",
                        "card-dark": "#160a0a",
                    },
                    fontFamily: {
                        "display": ["Inter"]
                    },
                    borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" },
                },
            },
        }
    </script>
    <style>
        .glossy-gradient {
            background: radial-gradient(circle at top right, #1a0808, #0a0505);
        }

        .hero-pattern {
            background-image: radial-gradient(#8000001a 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .glow-button {
            box-shadow: 0 0 15px rgba(128, 0, 0, 0.4);
        }

        .project-card-glow:hover {
            box-shadow: 0 0 20px rgba(128, 0, 0, 0.2);
            border-color: #800000;
        }
    </style>
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
</head>

<body
    class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 selection:bg-primary selection:text-white">
    <div class="relative flex min-h-screen flex-col overflow-x-hidden glossy-gradient hero-pattern">
        @include('components.dotted-surface')
        <!-- Top Navigation -->
        @include('components.navbar')

        <main class="flex-1">
            @yield('content')
        </main>

        <!-- Footer -->
        @include('components.footer')
    </div>
</body>

</html>