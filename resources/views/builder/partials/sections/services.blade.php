@php
    $c = $section->content ?? [];
    $items = $c['items'] ?? [];
    $note = $c['note'] ?? null;
@endphp

<section id="services" class="py-16 lg:py-24 px-4 sm:px-6 lg:px-8 bg-slate-50 border-t border-slate-200/60">
    <div class="max-w-6xl mx-auto">
        <div class="text-center max-w-3xl mx-auto mb-14">
            <span class="text-xs uppercase font-bold tracking-wider px-3 py-1 rounded-full" style="background-color: {{ $theme['accent_color'] ?? '#e0e7ff' }}; color: {{ $theme['primary_color'] ?? '#4f46e5' }};">
                {{ $section->subtitle ?: 'Offerings' }}
            </span>
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight mt-4 text-slate-900" style="font-family: {{ $theme['heading_font'] ?? 'inherit' }};">
                {{ $section->title ?: 'Services & Pricing' }}
            </h2>
            @if($note)
                <p class="text-xs text-slate-500 mt-2 font-medium"><i class="fa-solid fa-circle-info mr-1 text-indigo-500"></i> {{ $note }}</p>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($items as $item)
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs hover:shadow-md hover:border-indigo-300 transition-all flex flex-col justify-between group">
                    <div>
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <h3 class="font-bold text-lg text-slate-900 group-hover:text-indigo-600 transition-colors">
                                {{ $item['name'] ?? 'Service Item' }}
                            </h3>
                            @if(!empty($item['badge']))
                                <span class="text-xs font-semibold px-2 py-0.5 rounded-md" style="background-color: {{ $theme['accent_color'] ?? '#e0e7ff' }}; color: {{ $theme['primary_color'] ?? '#4f46e5' }};">
                                    {{ $item['badge'] }}
                                </span>
                            @endif
                        </div>

                        <p class="text-slate-600 text-sm leading-relaxed mb-6">
                            {{ $item['description'] ?? 'High quality service delivered by our experienced team.' }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            @if(!empty($item['price']))
                                <span class="text-xs text-slate-400 block font-medium uppercase tracking-wider">Price</span>
                                <span class="font-extrabold text-xl" style="color: {{ $theme['primary_color'] ?? '#4f46e5' }};">
                                    {{ $item['price'] }}
                                </span>
                            @else
                                <span class="text-xs text-slate-400 font-medium italic">Pricing on inquiry</span>
                            @endif
                        </div>

                        <a href="#contact" class="text-xs font-bold text-slate-700 hover:text-indigo-600 flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                            Inquire <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
