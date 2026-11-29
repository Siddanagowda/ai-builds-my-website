@php
    $c = $section->content ?? [];
    $rawPhotos = $c['photos'] ?? [];

    // Fallback curated Unsplash photos based on category/vibe
    $defaultPhotos = [
        ['url' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80', 'caption' => 'Artisanal Preparation & Craftsmanship'],
        ['url' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=800&q=80', 'caption' => 'Welcoming & Authentic Atmosphere'],
        ['url' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=800&q=80', 'caption' => 'Fresh Local Ingredients Daily'],
    ];

    $photos = [];
    foreach ($rawPhotos as $idx => $p) {
        $url = $p['url'] ?? '';
        // If Gemini gave a relative local path that doesn't exist, replace with high-res photo
        if (!str_starts_with($url, 'http')) {
            $url = $defaultPhotos[$idx % count($defaultPhotos)]['url'];
        }
        $photos[] = [
            'url' => $url,
            'caption' => $p['caption'] ?? 'Photo',
        ];
    }

    if (empty($photos)) {
        $photos = $defaultPhotos;
    }
@endphp

<section id="gallery" class="py-16 lg:py-24 px-4 sm:px-6 lg:px-8 bg-white border-t border-slate-100">
    <div class="max-w-6xl mx-auto">
        <div class="text-center max-w-3xl mx-auto mb-14">
            <span class="text-xs uppercase font-bold tracking-wider px-3 py-1 rounded-full" style="background-color: {{ $theme['accent_color'] ?? '#e0e7ff' }}; color: {{ $theme['primary_color'] ?? '#4f46e5' }};">
                {{ $section->subtitle ?: 'Visual Highlights' }}
            </span>
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight mt-4 text-slate-900" style="font-family: {{ $theme['heading_font'] ?? 'inherit' }};">
                {{ $section->title ?: 'Gallery' }}
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach($photos as $photo)
                <div class="group relative rounded-2xl overflow-hidden border border-slate-200 aspect-4/3 bg-slate-100 shadow-xs">
                    <img src="{{ $photo['url'] }}"
                         alt="{{ $photo['caption'] }}"
                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80';"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @if(!empty($photo['caption']))
                        <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-black/80 via-black/40 to-transparent text-white text-xs font-medium">
                            {{ $photo['caption'] }}
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
