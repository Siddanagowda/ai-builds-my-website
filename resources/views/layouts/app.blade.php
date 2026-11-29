<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'AI Builds My Website - Instant Business Website Builder' }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Inter', 'system-ui', 'sans-serif'],
                        serif: ['Playfair Display', 'Georgia', 'serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        [x-cloak] { display: none !important; }
        .gradient-hero {
            background: radial-gradient(circle at 10% 20%, rgba(99, 102, 241, 0.08) 0%, transparent 40%),
                        radial-gradient(circle at 90% 80%, rgba(59, 130, 246, 0.08) 0%, transparent 40%);
        }
    </style>
    @stack('styles')
</head>
<body class="h-full flex flex-col font-sans text-slate-800 antialiased selection:bg-indigo-500 selection:text-white">

    <!-- Global Navigation -->
    <nav class="bg-white/90 backdrop-blur-md sticky top-0 z-40 border-b border-slate-200/80 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-3">
                    <a href="{{ route('builder.index') }}" class="flex items-center space-x-2.5 group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-blue-500 flex items-center justify-center text-white shadow-md shadow-indigo-500/20 group-hover:scale-105 transition-transform">
                            <i class="fa-solid fa-wand-magic-sparkles text-lg"></i>
                        </div>
                        <div>
                            <span class="font-extrabold text-xl tracking-tight text-slate-900 flex items-center gap-1.5">
                                AI Builds My Website
                                <span class="bg-indigo-100 text-indigo-700 text-xs px-2 py-0.5 rounded-full font-semibold border border-indigo-200/50">Laravel + Gemini</span>
                            </span>
                        </div>
                    </a>
                </div>

                <div class="flex items-center space-x-3">
                    <a href="{{ route('builder.index') }}" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition-colors px-3 py-2 rounded-lg hover:bg-slate-100">
                        <i class="fa-solid fa-plus-circle mr-1.5 text-indigo-500"></i> New Website
                    </a>
                    <a href="https://github.com" target="_blank" class="text-sm font-medium text-slate-500 hover:text-slate-800 px-3 py-2">
                        <i class="fa-brands fa-github text-lg"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Notifications -->
    @if(session('success'))
        <div class="bg-emerald-50 border-b border-emerald-200 px-4 py-3 text-emerald-800 text-sm font-medium flex items-center justify-between shadow-xs">
            <div class="max-w-7xl mx-auto flex items-center space-x-2 w-full">
                <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border-b border-rose-200 px-4 py-3 text-rose-800 text-sm font-medium flex items-center justify-between shadow-xs">
            <div class="max-w-7xl mx-auto flex items-center space-x-2 w-full">
                <i class="fa-solid fa-triangle-exclamation text-rose-600 text-base"></i>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Global Footer -->
    <footer class="bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row justify-between items-center gap-3">
            <p>
                <strong>AI Builds My Website</strong> &copy; {{ date('Y') }}. Built with Laravel 11/12, MySQL 8.0 &amp; Google Gemini.
            </p>
            <div class="flex items-center space-x-4 text-slate-400">
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-shield-halved text-indigo-500"></i> Prompt Injection Guard</span>
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-scale-balanced text-emerald-500"></i> Discrepancy Detector</span>
                <span class="flex items-center gap-1.5"><i class="fa-solid fa-bolt text-amber-500"></i> Fallback Engine</span>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
