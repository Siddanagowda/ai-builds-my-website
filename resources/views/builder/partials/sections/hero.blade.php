@php
    $c = $section->content ?? [];
    $headline = $c['headline'] ?? $section->title ?? 'Welcome';
    $subheadline = $c['subheadline'] ?? $section->subtitle ?? '';
    $badge = $c['badge'] ?? null;
    $primaryCta = $c['primary_cta'] ?? ['label' => 'Contact Us', 'url' => '#contact'];
    $secondaryCta = $c['secondary_cta'] ?? ['label' => 'Learn More', 'url' => '#about'];
@endphp

<section id="hero" class="relative py-20 lg:py-28 px-4 sm:px-6 lg:px-8 overflow-hidden transition-all duration-300" style="background: radial-gradient(circle at 15% 15%, {{ $theme['accent_color'] ?? '#e0e7ff' }}44 0%, transparent 45%), radial-gradient(circle at 85% 85%, {{ $theme['primary_color'] ?? '#4f46e5' }}15 0%, transparent 45%);">
    <div class="max-w-5xl mx-auto text-center relative z-10">
        @if($badge)
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold tracking-wide uppercase shadow-xs mb-6" style="background-color: {{ $theme['accent_color'] ?? '#e0e7ff' }}; color: {{ $theme['primary_color'] ?? '#4f46e5' }};">
                <i class="fa-solid fa-certificate"></i>
                <span>{{ $badge }}</span>
            </div>
        @endif

        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight mb-6 leading-tight" style="color: {{ $theme['text_color'] ?? '#0f172a' }}; font-family: {{ $theme['heading_font'] ?? 'inherit' }};">
            {{ $headline }}
        </h1>

        <p class="max-w-2xl mx-auto text-lg sm:text-xl text-slate-600 mb-10 leading-relaxed">
            {{ $subheadline }}
        </p>

        <div class="flex flex-wrap items-center justify-center gap-4">
            @if(!empty($primaryCta['label']))
                <a href="{{ $primaryCta['url'] ?? '#contact' }}" class="inline-flex items-center justify-center px-6 py-3.5 text-base font-bold text-white shadow-lg shadow-indigo-500/25 hover:shadow-xl hover:scale-105 active:scale-95 transition-all duration-200" style="background-color: {{ $theme['primary_color'] ?? '#4f46e5' }}; border-radius: {{ $theme['border_radius'] ?? '0.5rem' }};">
                    {{ $primaryCta['label'] }}
                    <i class="fa-solid fa-arrow-right ml-2 text-sm"></i>
                </a>
            @endif

            @if(!empty($secondaryCta['label']))
                <a href="{{ $secondaryCta['url'] ?? '#services' }}" class="inline-flex items-center justify-center px-6 py-3.5 text-base font-semibold border border-slate-300 bg-white/80 backdrop-blur-xs text-slate-800 hover:bg-slate-50 hover:border-slate-400 active:scale-95 transition-all duration-200 shadow-xs" style="border-radius: {{ $theme['border_radius'] ?? '0.5rem' }};">
                    {{ $secondaryCta['label'] }}
                </a>
            @endif
        </div>
    </div>
</section>
