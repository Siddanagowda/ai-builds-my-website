@php
    $c = $section->content ?? [];
    $faqs = $c['faqs'] ?? [];
@endphp

<section id="faq" class="py-16 lg:py-24 px-4 sm:px-6 lg:px-8 bg-slate-50 border-t border-slate-200/60" x-data="{ openFaq: null }">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-14">
            <span class="text-xs uppercase font-bold tracking-wider px-3 py-1 rounded-full" style="background-color: {{ $theme['accent_color'] ?? '#e0e7ff' }}; color: {{ $theme['primary_color'] ?? '#4f46e5' }};">
                {{ $section->subtitle ?: 'Common Questions' }}
            </span>
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight mt-4 text-slate-900" style="font-family: {{ $theme['heading_font'] ?? 'inherit' }};">
                {{ $section->title ?: 'Frequently Asked Questions' }}
            </h2>
        </div>

        <div class="space-y-4">
            @foreach($faqs as $index => $faq)
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
                    <button type="button" @click="openFaq = (openFaq === {{ $index }} ? null : {{ $index }})" class="w-full px-6 py-4.5 text-left font-bold text-slate-900 flex justify-between items-center hover:bg-slate-50/50 transition-colors">
                        <span class="text-base">{{ $faq['q'] ?? 'Question' }}</span>
                        <i class="fa-solid fa-chevron-down text-xs text-slate-400 transition-transform duration-200" :class="{ 'rotate-180 text-indigo-600': openFaq === {{ $index }} }"></i>
                    </button>
                    <div x-show="openFaq === {{ $index }}" x-collapse x-cloak class="px-6 pb-5 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        {{ $faq['a'] ?? 'Answer' }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
