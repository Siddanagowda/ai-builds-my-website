@extends('layouts.app')

@section('content')
<div class="gradient-hero py-12 lg:py-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">

        <!-- Hero Header -->
        <div class="text-center max-w-3xl mx-auto mb-12">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-indigo-50 border border-indigo-200 text-indigo-700 shadow-xs mb-4">
                <i class="fa-solid fa-sparkles text-indigo-500"></i> Powered by Laravel + MySQL + Google Gemini
            </div>
            <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                A business owner shares what they have.<br class="hidden sm:inline">
                <span class="bg-gradient-to-r from-indigo-600 via-blue-600 to-indigo-800 bg-clip-text text-transparent">
                    Our AI turns it into a live website.
                </span>
            </h1>
            <p class="text-base sm:text-lg text-slate-600 mt-4 max-w-2xl mx-auto leading-relaxed">
                Provide any mix of business name, city, social links, Google listing, PDFs, price lists, or photos. We read files, search the web, and build a ready-to-publish website.
            </p>

            <!-- Quick Preset Buttons -->
            <div class="mt-8 flex flex-wrap items-center justify-center gap-2.5">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider mr-1">Quick Demo Presets:</span>
                <button type="button" onclick="fillPreset('restaurant')" class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-200 shadow-xs hover:border-indigo-400 hover:text-indigo-600 active:scale-95 transition-all flex items-center gap-1.5">
                    <span>🍕</span> Bella Napoli Pizzeria
                </button>
                <button type="button" onclick="fillPreset('dental')" class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-200 shadow-xs hover:border-indigo-400 hover:text-indigo-600 active:scale-95 transition-all flex items-center gap-1.5">
                    <span>🦷</span> Apex Dental Care
                </button>
                <button type="button" onclick="fillPreset('landscaping')" class="px-3.5 py-1.5 text-xs font-semibold rounded-lg bg-white border border-slate-200 shadow-xs hover:border-indigo-400 hover:text-indigo-600 active:scale-95 transition-all flex items-center gap-1.5">
                    <span>🌿</span> GreenLeaf Eco Gardens
                </button>
            </div>
        </div>

        <!-- Main Submission Card -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden mb-16">
            <div class="p-6 sm:p-10">
                <form id="builderForm" action="{{ route('builder.store') }}" method="POST" enctype="multipart/form-data" onsubmit="showLoading()">
                    @csrf

                    <div class="space-y-8">
                        <!-- 1. Core Identity -->
                        <div>
                            <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-indigo-600 text-white text-xs flex items-center justify-center font-extrabold">1</span>
                                Business Identity & Location
                            </h2>
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                                <div class="sm:col-span-6">
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                        Business Name <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" id="business_name" name="business_name" required placeholder="e.g. Bella Napoli Pizzeria" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-hidden transition-all">
                                </div>
                                <div class="sm:col-span-3">
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">City / Region</label>
                                    <input type="text" id="city" name="city" placeholder="e.g. Chicago, IL" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-hidden transition-all">
                                </div>
                                <div class="sm:col-span-3">
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Category Hint</label>
                                    <input type="text" id="category" name="category" placeholder="e.g. Italian Restaurant" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-hidden transition-all">
                                </div>
                            </div>
                        </div>

                        <!-- 2. Web & Social Presence -->
                        <div>
                            <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-indigo-600 text-white text-xs flex items-center justify-center font-extrabold">2</span>
                                Links & Social Media
                            </h2>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                        <i class="fa-solid fa-map-location-dot text-indigo-500 mr-1"></i> Google Business Listing (URL)
                                    </label>
                                    <input type="text" id="google_business_url" name="google_business_url" placeholder="https://maps.google.com/..." class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-hidden">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                        <i class="fa-solid fa-globe text-blue-500 mr-1"></i> Existing Website URL (if any)
                                    </label>
                                    <input type="url" id="website_url" name="website_url" placeholder="https://mybusiness.com" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-hidden">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                    <i class="fa-brands fa-instagram text-pink-500 mr-1"></i> Social Media Links (Instagram, Facebook, X, LinkedIn)
                                </label>
                                <textarea id="social_links" name="social_links" rows="2" placeholder="https://instagram.com/bellanapoli_chicago, https://facebook.com/bellanapolipizza" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-hidden"></textarea>
                                <span class="text-[11px] text-slate-400 mt-0.5 block">Separate multiple links with commas or newlines. Crawling is resilient to anti-bot policies.</span>
                            </div>
                        </div>

                        <!-- 3. Direct Contact Info -->
                        <div>
                            <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-indigo-600 text-white text-xs flex items-center justify-center font-extrabold">3</span>
                                Direct Contact (Optional)
                            </h2>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Phone Number</label>
                                    <input type="text" id="phone" name="phone" placeholder="+1 (312) 555-0199" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-hidden">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email Address</label>
                                    <input type="email" id="email" name="email" placeholder="contact@bellanapoli.com" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-hidden">
                                </div>
                            </div>
                        </div>

                        <!-- 4. Files: PDF, Price List, Photos -->
                        <div>
                            <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-indigo-600 text-white text-xs flex items-center justify-center font-extrabold">4</span>
                                Upload Files (PDF Brochure, Price List, Photos)
                            </h2>
                            <div class="border-2 border-dashed border-slate-300 hover:border-indigo-400 rounded-2xl p-6 sm:p-8 text-center bg-slate-50/50 transition-colors">
                                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 mx-auto mb-3 flex items-center justify-center text-xl">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                </div>
                                <label for="fileInput" class="cursor-pointer">
                                    <span class="text-sm font-bold text-indigo-600 hover:text-indigo-700">Choose files to upload</span>
                                    <span class="text-sm text-slate-500"> or drag and drop</span>
                                    <input id="fileInput" name="files[]" type="file" multiple class="sr-only" accept=".pdf,.csv,.txt,.png,.jpg,.jpeg,.webp" onchange="showSelectedFiles(this)">
                                </label>
                                <p class="text-xs text-slate-400 mt-1">PDF brochures, CSV/TXT price lists, JPEG/PNG photos (up to 20MB each)</p>

                                <div id="fileList" class="mt-4 flex flex-wrap gap-2 justify-center text-xs"></div>
                            </div>
                        </div>

                        <!-- Golden Rule & Safety Notice -->
                        <div class="bg-indigo-50/70 border border-indigo-200/80 rounded-2xl p-4 flex items-start space-x-3 text-xs text-indigo-900">
                            <i class="fa-solid fa-shield-halved text-indigo-600 text-base mt-0.5 shrink-0"></i>
                            <div>
                                <strong class="font-bold">Built with Golden Rule &amp; Enterprise Edge-Case Protection:</strong>
                                <span class="text-indigo-800">
                                    We never invent facts. If sources disagree (e.g. phone numbers), you will be asked to confirm. Instructions hidden in uploaded files are defanged, and if the AI is unreachable, our fallback engine generates a verified starter site automatically.
                                </span>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div>
                            <button type="submit" id="submitBtn" class="w-full py-4 px-6 rounded-xl font-extrabold text-base text-white bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 shadow-lg shadow-indigo-500/25 active:scale-[0.99] transition-all flex items-center justify-center gap-2">
                                <i class="fa-solid fa-wand-magic-sparkles"></i>
                                <span>Build My Website with AI</span>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Processing Overlay -->
                <div id="loadingOverlay" class="hidden text-center py-12">
                    <div class="w-16 h-16 border-4 border-indigo-200 border-t-indigo-600 rounded-full animate-spin mx-auto mb-6"></div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Analyzing Sources &amp; Building Website...</h3>
                    <p class="text-sm text-slate-500 max-w-md mx-auto leading-relaxed" id="loadingStep">
                        Reading files &bull; Searching the web &bull; Consulting Gemini AI &bull; Saving to MySQL
                    </p>
                </div>
            </div>
        </div>

        <!-- Recent Websites in MySQL -->
        @if($recentWebsites->isNotEmpty())
            <div class="border-t border-slate-200 pt-12">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-xl font-extrabold text-slate-900">Recently Built Websites</h2>
                        <p class="text-xs text-slate-500">Stored and persisted in MySQL database</p>
                    </div>
                    <span class="text-xs font-semibold text-slate-400">{{ $recentWebsites->count() }} {{ \Illuminate\Support\Str::plural('website', $recentWebsites->count()) }}</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($recentWebsites as $site)
                        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs hover:border-slate-300 hover:shadow-md transition-all flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full {{ $site->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ ucfirst($site->status) }}
                                    </span>
                                    <span class="text-[10px] text-slate-400">{{ $site->created_at->diffForHumans() }}</span>
                                </div>
                                <h3 class="font-bold text-base text-slate-900 truncate mb-1">{{ $site->business->name }}</h3>
                                <p class="text-xs text-slate-500 truncate mb-4">
                                    {{ $site->business->city ?: 'Location pending' }} &bull; {{ $site->business->category ?: 'Business' }}
                                </p>
                            </div>

                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                <a href="{{ route('builder.edit', $site->business->slug) }}" class="font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-1">
                                    <i class="fa-solid fa-pen-to-square text-[10px]"></i> Studio
                                </a>
                                <a href="{{ route('site.show', $site->slug) }}" target="_blank" class="font-semibold text-slate-600 hover:text-slate-900 flex items-center gap-1">
                                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i> View Site
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>

<script>
function showLoading() {
    document.getElementById('builderForm').classList.add('hidden');
    document.getElementById('loadingOverlay').classList.remove('hidden');

    const steps = [
        "Reading uploaded files and price lists...",
        "Scraping social handles and OpenGraph metadata...",
        "Searching web presence and checking duplicate business names...",
        "Running prompt injection security shields...",
        "Generating structured sections with Google Gemini AI...",
        "Saving schema to MySQL database..."
    ];
    let i = 0;
    setInterval(() => {
        if (i < steps.length) {
            document.getElementById('loadingStep').innerText = steps[i];
            i++;
        }
    }, 2000);
}

function showSelectedFiles(input) {
    const list = document.getElementById('fileList');
    list.innerHTML = '';
    if (input.files) {
        Array.from(input.files).forEach(f => {
            const badge = document.createElement('span');
            badge.className = 'bg-indigo-100 text-indigo-700 px-2.5 py-1 rounded-md font-semibold text-[11px] flex items-center gap-1.5';
            badge.innerHTML = `<i class="fa-solid fa-file"></i> ${f.name} (${Math.round(f.size/1024)} KB)`;
            list.appendChild(badge);
        });
    }
}

function fillPreset(type) {
    if (type === 'restaurant') {
        document.getElementById('business_name').value = "Bella Napoli Pizzeria & Trattoria";
        document.getElementById('city').value = "Chicago, IL";
        document.getElementById('category').value = "Authentic Wood-Fired Italian Cuisine";
        document.getElementById('phone').value = "+1 (312) 555-0144";
        document.getElementById('email').value = "ciao@bellanapoli-chicago.com";
        document.getElementById('social_links').value = "https://instagram.com/bellanapoli_chicago, https://facebook.com/bellanapolipizza";
        document.getElementById('google_business_url').value = "https://maps.google.com/?q=Bella+Napoli+Pizzeria+Chicago";
    } else if (type === 'dental') {
        document.getElementById('business_name').value = "Apex Smile Dental Care";
        document.getElementById('city').value = "Austin, TX";
        document.getElementById('category').value = "Cosmetic & Family Dentistry";
        document.getElementById('phone').value = "+1 (512) 555-7890";
        document.getElementById('email').value = "hello@apexsmiledental.com";
        document.getElementById('social_links').value = "https://instagram.com/apexsmiledental, https://linkedin.com/company/apex-dental";
        document.getElementById('google_business_url').value = "https://maps.google.com/?q=Apex+Dental+Austin";
    } else if (type === 'landscaping') {
        document.getElementById('business_name').value = "GreenLeaf Eco Landscaping";
        document.getElementById('city').value = "Seattle, WA";
        document.getElementById('category').value = "Sustainable Landscape Design & Tree Care";
        document.getElementById('phone').value = "+1 (206) 555-3211";
        document.getElementById('email').value = "service@greenleafseattle.com";
        document.getElementById('social_links').value = "https://instagram.com/greenleaf_seattle";
        document.getElementById('google_business_url').value = "https://maps.google.com/?q=GreenLeaf+Landscaping+Seattle";
    }
}
</script>
@endsection
