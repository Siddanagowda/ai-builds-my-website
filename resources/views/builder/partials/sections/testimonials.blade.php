@php
    $c = $section->content ?? [];
    $items = $c['items'] ?? [];
    $note = $c['note'] ?? null;
@endphp

<section id="testimonials" class="py-16 lg:py-24 px-4 sm:px-6 lg:px-8 bg-slate-50 border-t border-slate-200/60">
    <div class="max-w-6xl mx-auto">
        <div class="text-center max-w-3xl mx-auto mb-14">
            <span class="text-xs uppercase font-bold tracking-wider px-3 py-1 rounded-full" style="background-color: {{ $theme['accent_color'] ?? '#e0e7ff' }}; color: {{ $theme['primary_color'] ?? '#4f46e5' }};">
                {{ $section->subtitle ?: 'Customer Feedback' }}
            </span>
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight mt-4 text-slate-900" style="font-family: {{ $theme['heading_font'] ?? 'inherit' }};">
                {{ $section->title ?: 'What People Say' }}
            </h2>
            @if($note)
                <p class="text-xs text-slate-500 mt-2 font-medium">{{ $note }}</p>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($items as $item)
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs flex flex-col justify-between">
                    <div>
                        <!-- Stars -->
                        <div class="flex text-amber-400 text-sm mb-4">
                            @for($i = 0; $i < ($item['rating'] ?? 5); $i++)
                                <i class="fa-solid fa-star"></i>
                            @endfor
                        </div>
                        <p class="text-slate-700 italic text-sm leading-relaxed mb-6">
                            "{{ $item['quote'] ?? 'Outstanding service and unmatched quality.' }}"
                        </p>
                    </div>

                    <div class="flex items-center space-x-3 pt-4 border-t border-slate-100">
                        <div class="w-9 h-9 rounded-full bg-slate-100 flex items-center justify-center font-bold text-xs text-slate-600">
                            {{ substr($item['author'] ?? 'C', 0, 1) }}
                        </div>
                        <div>
                            <div class="font-bold text-slate-900 text-sm">{{ $item['author'] ?? 'Client' }}</div>
                            <div class="text-xs text-slate-500">{{ $item['role'] ?? 'Verified Customer' }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
