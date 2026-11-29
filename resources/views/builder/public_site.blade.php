<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $website->title }}</title>
    @if($website->meta_description)
        <meta name="description" content="{{ $website->meta_description }}">
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @php
        $theme = $website->theme ?? [];
        $nav = $website->navigation ?? [
            ['label' => 'Home', 'href' => '#hero'],
            ['label' => 'About', 'href' => '#about'],
            ['label' => 'Menu & Offerings', 'href' => '#services'],
            ['label' => 'Why Us', 'href' => '#features'],
            ['label' => 'Gallery', 'href' => '#gallery'],
            ['label' => 'FAQ', 'href' => '#faq'],
            ['label' => 'Contact', 'href' => '#contact'],
        ];
    @endphp

    <style>
        [x-cloak] { display: none !important; }
        body {
            font-family: {{ $theme['font_family'] ?? "'Plus Jakarta Sans', system-ui, sans-serif" }};
            color: {{ $theme['text_color'] ?? '#0f172a' }};
            background-color: {{ $theme['background_color'] ?? '#ffffff' }};
        }
        h1, h2, h3, .heading-font {
            font-family: {{ $theme['heading_font'] ?? "'Plus Jakarta Sans', sans-serif" }};
        }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased overflow-x-hidden" x-data="{ mobileMenuOpen: false }">

    <!-- Header Navigation -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <a href="#hero" class="flex items-center space-x-3 group shrink-0 max-w-[50%] sm:max-w-xs">
                    @if($website->business->logo_url)
                        <img src="{{ $website->business->logo_url }}" alt="{{ $website->business->name }}" class="h-10 w-auto object-contain">
                    @else
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white font-extrabold text-lg shadow-sm shrink-0" style="background-color: {{ $theme['primary_color'] ?? '#4f46e5' }};">
                            {{ substr($website->business->name, 0, 1) }}
                        </div>
                    @endif
                    <span class="font-extrabold text-base sm:text-lg tracking-tight text-slate-900 group-hover:text-indigo-600 transition-colors truncate">
                        {{ $website->business->name }}
                    </span>
                </a>

                <!-- Desktop Nav (lg and above to prevent wrapping) -->
                <nav class="hidden lg:flex items-center space-x-6">
                    @foreach($nav as $item)
                        <a href="{{ $item['href'] }}" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 transition-colors">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                    <a href="#contact" class="px-4 py-2 text-xs font-bold text-white rounded-lg shadow-sm hover:opacity-95 transition-all shrink-0" style="background-color: {{ $theme['primary_color'] ?? '#4f46e5' }}; border-radius: {{ $theme['border_radius'] ?? '0.5rem' }};">
                        Book / Contact
                    </a>
                </nav>

                <!-- Mobile / Tablet Menu Button -->
                <div class="flex lg:hidden">
                    <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 text-slate-600 hover:text-slate-900 focus:outline-hidden">
                        <i class="fa-solid fa-bars text-xl" x-show="!mobileMenuOpen"></i>
                        <i class="fa-solid fa-xmark text-xl" x-show="mobileMenuOpen" x-cloak></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileMenuOpen" x-cloak class="lg:hidden border-b border-slate-200 bg-white px-4 pt-2 pb-6 space-y-2 shadow-lg">
            @foreach($nav as $item)
                <a href="{{ $item['href'] }}" @click="mobileMenuOpen = false" class="block py-2 text-base font-semibold text-slate-700 hover:text-indigo-600">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <div class="pt-4">
                <a href="#contact" @click="mobileMenuOpen = false" class="block text-center w-full py-3 text-sm font-bold text-white rounded-lg shadow-sm" style="background-color: {{ $theme['primary_color'] ?? '#4f46e5' }};">
                    Book / Contact
                </a>
            </div>
        </div>
    </header>

    <!-- Main Sections -->
    <main class="flex-1">
        @foreach($website->sections as $section)
            @includeIf('builder.partials.sections.' . $section->section_type, [
                'section' => $section,
                'theme' => $theme,
                'website' => $website,
            ])
        @endforeach
    </main>

    <!-- Floating Badge (Creator attribution) -->
    <div class="fixed bottom-4 right-4 z-50">
        <a href="{{ route('builder.index') }}" class="inline-flex items-center gap-2 bg-slate-900/90 text-white text-xs font-semibold px-3.5 py-2 rounded-full shadow-lg backdrop-blur-md border border-slate-700 hover:bg-black transition-colors">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            Built with AI Builds My Website
        </a>
    </div>

</body>
</html>
