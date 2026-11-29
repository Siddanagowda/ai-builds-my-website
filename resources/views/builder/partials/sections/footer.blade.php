@php
    $c = $section->content ?? [];
    $copyright = $c['copyright'] ?? ("© " . date('Y') . " " . $website->business->name . ". All rights reserved.");
    $tagline = $c['tagline'] ?? $website->business->tagline;
    $socials = $website->business->social_links ?? [];
@endphp

<footer id="footer" class="py-12 px-4 sm:px-6 lg:px-8 border-t border-slate-200 bg-slate-900 text-slate-400 text-sm">
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
        <div class="text-center md:text-left">
            <span class="font-extrabold text-xl text-white tracking-tight block">
                {{ $website->business->name }}
            </span>
            @if($tagline)
                <p class="text-xs text-slate-400 mt-1 max-w-sm">{{ $tagline }}</p>
            @endif
        </div>

        @if(!empty($socials))
            <div class="flex items-center space-x-4">
                @foreach($socials as $platform => $info)
                    @php $link = is_array($info) ? ($info['url'] ?? '#') : $info; @endphp
                    @if($link && $link !== '#')
                        <a href="{{ $link }}" target="_blank" class="w-9 h-9 rounded-full bg-slate-800 text-slate-300 hover:text-white hover:bg-slate-700 flex items-center justify-center transition-colors">
                            @if(stripos($platform, 'instagram') !== false)
                                <i class="fa-brands fa-instagram"></i>
                            @elseif(stripos($platform, 'facebook') !== false)
                                <i class="fa-brands fa-facebook-f"></i>
                            @elseif(stripos($platform, 'twitter') !== false || stripos($platform, 'x') !== false)
                                <i class="fa-brands fa-x-twitter"></i>
                            @elseif(stripos($platform, 'linkedin') !== false)
                                <i class="fa-brands fa-linkedin-in"></i>
                            @else
                                <i class="fa-solid fa-link"></i>
                            @endif
                        </a>
                    @endif
                @endforeach
            </div>
        @endif

        <div class="text-xs text-slate-500 text-center md:text-right">
            {{ $copyright }}
        </div>
    </div>
</footer>
