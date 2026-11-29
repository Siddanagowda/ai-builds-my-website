@php
    $c = $section->content ?? [];
    $body = $c['body'] ?? '';
    $highlights = $c['highlights'] ?? [];
@endphp

<section id="about" class="py-16 lg:py-24 px-4 sm:px-6 lg:px-8 border-t border-slate-100 bg-white">
    <div class="max-w-6xl mx-auto">
        <div class="text-center max-w-3xl mx-auto mb-14">
            <span class="text-xs uppercase font-bold tracking-wider px-3 py-1 rounded-full" style="background-color: {{ $theme['accent_color'] ?? '#e0e7ff' }}; color: {{ $theme['primary_color'] ?? '#4f46e5' }};">
                {{ $section->subtitle ?: 'Our Journey' }}
            </span>
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight mt-4 text-slate-900" style="font-family: {{ $theme['heading_font'] ?? 'inherit' }};">
                {{ $section->title ?: 'About Us' }}
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7">
                <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed text-base sm:text-lg whitespace-pre-line">
                    {{ $body }}
                </div>
            </div>

            <div class="lg:col-span-5 space-y-4">
                @foreach($highlights as $hl)
                    <div class="p-5 rounded-xl border border-slate-200/80 bg-slate-50/60 shadow-xs flex items-start space-x-4 hover:border-slate-300 transition-colors">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0 text-white font-bold" style="background-color: {{ $theme['primary_color'] ?? '#4f46e5' }};">
                            <i class="fa-solid fa-check text-sm"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-base">{{ $hl['title'] ?? 'Feature' }}</h4>
                            <p class="text-slate-600 text-sm mt-0.5">{{ $hl['desc'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
