@php
    $c = $section->content ?? [];
    $phone = $c['phone'] ?? $website->business->phone;
    $email = $c['email'] ?? $website->business->email;
    $address = $c['address'] ?? $website->business->address;
    $hours = $c['hours'] ?? ($website->business->opening_hours ?? []);
    $mapQuery = $c['map_query'] ?? urlencode($website->business->name . ' ' . $website->business->city);
@endphp

<section id="contact" class="py-16 lg:py-24 px-4 sm:px-6 lg:px-8 bg-white border-t border-slate-100">
    <div class="max-w-6xl mx-auto">
        <div class="text-center max-w-3xl mx-auto mb-14">
            <span class="text-xs uppercase font-bold tracking-wider px-3 py-1 rounded-full" style="background-color: {{ $theme['accent_color'] ?? '#e0e7ff' }}; color: {{ $theme['primary_color'] ?? '#4f46e5' }};">
                {{ $section->subtitle ?: 'Connect With Us' }}
            </span>
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight mt-4 text-slate-900" style="font-family: {{ $theme['heading_font'] ?? 'inherit' }};">
                {{ $section->title ?: 'Get In Touch & Visit' }}
            </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Contact Info & Hours -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                    <h3 class="font-bold text-lg text-slate-900 mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-address-book text-indigo-600"></i> Contact Details
                    </h3>

                    <div class="space-y-4 text-sm">
                        @if($phone)
                            <div class="flex items-center space-x-3 text-slate-700">
                                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-phone text-xs"></i>
                                </div>
                                <div>
                                    <span class="text-xs text-slate-400 block font-medium">Phone</span>
                                    <a href="tel:{{ $phone }}" class="font-semibold hover:text-indigo-600">{{ $phone }}</a>
                                </div>
                            </div>
                        @endif

                        @if($email)
                            <div class="flex items-center space-x-3 text-slate-700">
                                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-envelope text-xs"></i>
                                </div>
                                <div>
                                    <span class="text-xs text-slate-400 block font-medium">Email</span>
                                    <a href="mailto:{{ $email }}" class="font-semibold hover:text-indigo-600">{{ $email }}</a>
                                </div>
                            </div>
                        @endif

                        @if($address)
                            <div class="flex items-start space-x-3 text-slate-700">
                                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0 mt-0.5">
                                    <i class="fa-solid fa-location-dot text-xs"></i>
                                </div>
                                <div>
                                    <span class="text-xs text-slate-400 block font-medium">Location</span>
                                    <span class="font-semibold">{{ $address }}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Hours -->
                @if(!empty($hours))
                    <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                        <h3 class="font-bold text-base text-slate-900 mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-clock text-indigo-600"></i> Opening Hours
                        </h3>
                        <div class="space-y-2 text-sm">
                            @foreach($hours as $day => $time)
                                <div class="flex justify-between py-1 border-b border-slate-200/60 last:border-0 text-slate-600">
                                    <span class="font-medium text-slate-800">{{ $day }}</span>
                                    <span class="font-semibold" style="color: {{ $theme['primary_color'] ?? '#4f46e5' }};">{{ $time }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Inquiry Form & Map -->
            <div class="lg:col-span-7 space-y-6">
                <div class="bg-slate-50 rounded-2xl p-6 sm:p-8 border border-slate-200">
                    <h3 class="font-bold text-lg text-slate-900 mb-2">Send an Inquiry</h3>
                    <p class="text-xs text-slate-500 mb-6">Leave us a message and our team will get back to you promptly.</p>

                    <form onsubmit="event.preventDefault(); alert('Thank you! Your message has been sent to {{ $website->business->name }}.');" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Your Name</label>
                                <input type="text" required placeholder="John Doe" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-hidden bg-white">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Your Email</label>
                                <input type="email" required placeholder="john@example.com" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-hidden bg-white">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Message</label>
                            <textarea rows="3" required placeholder="Tell us how we can help you..." class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-hidden bg-white"></textarea>
                        </div>
                        <button type="submit" class="w-full py-3 px-4 font-bold text-sm text-white rounded-lg shadow-md hover:opacity-95 transition-all" style="background-color: {{ $theme['primary_color'] ?? '#4f46e5' }};">
                            Submit Message
                        </button>
                    </form>
                </div>

                <!-- Google Maps Embed -->
                <div class="rounded-2xl overflow-hidden border border-slate-200 h-64 bg-slate-100 shadow-xs">
                    <iframe
                        width="100%"
                        height="100%"
                        style="border:0"
                        loading="lazy"
                        allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade"
                        src="https://maps.google.com/maps?q={{ $mapQuery }}&t=&z=14&ie=UTF8&iwloc=&output=embed">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>
