@php
    $c = $section->content ?? [];
    $features = $c['features'] ?? [];
@endphp

<section id="features" class="py-16 lg:py-24 px-4 sm:px-6 lg:px-8 bg-white border-t border-slate-100">
    <div class="max-w-6xl mx-auto">
        <div class="text-center max-w-3xl mx-auto mb-14">
            <span class="text-xs uppercase font-bold tracking-wider px-3 py-1 rounded-full" style="background-color: {{ $theme['accent_color'] ?? '#e0e7ff' }}; color: {{ $theme['primary_color'] ?? '#4f46e5' }};">
                {{ $section->subtitle ?: 'Our Advantages' }}
            </span>
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight mt-4 text-slate-900" style="font-family: {{ $theme['heading_font'] ?? 'inherit' }};">
                {{ $section->title ?: 'Why Choose Us' }}
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($features as $feat)
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 hover:bg-white hover:border-slate-300 hover:shadow-sm transition-all text-center">
                    <div class="w-12 h-12 rounded-xl mx-auto mb-4 flex items-center justify-center text-white text-lg shadow-sm" style="background-color: {{ $theme['primary_color'] ?? '#4f46e5' }};">
                        @if(($feat['icon'] ?? '') === 'sparkles')
                            <i class="fa-solid fa-sparkles"></i>
                        @elseif(($feat['icon'] ?? '') === 'shield-check')
                            <i class="fa-solid fa-shield-halved"></i>
                        @elseif(($feat['icon'] ?? '') === 'clock')
                            <i class="fa-solid fa-clock"></i>
                        @elseif(($feat['icon'] ?? '') === 'heart')
                            <i class="fa-solid fa-heart"></i>
                        @else
                            <i class="fa-solid fa-check"></i>
                        @endif
                    </div>
                    <h3 class="font-bold text-slate-900 text-base mb-2">{{ $feat['title'] ?? 'Feature' }}</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">{{ $feat['description'] ?? '' }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
