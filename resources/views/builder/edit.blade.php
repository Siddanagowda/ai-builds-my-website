@extends('layouts.app')

@section('content')
<div class="h-[calc(100vh-4rem)] flex flex-col bg-slate-100 overflow-hidden" x-data="editorApp()">

    <!-- Studio Topbar -->
    <div class="bg-white border-b border-slate-200 px-4 sm:px-6 py-2.5 flex flex-wrap gap-2 items-center justify-between shadow-xs shrink-0 z-30">
        <div class="flex items-center space-x-3">
            <a href="{{ route('builder.index') }}" class="text-slate-400 hover:text-slate-600 text-sm p-1.5 rounded-md hover:bg-slate-100 transition-colors" title="Back to Dashboard">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="font-extrabold text-base text-slate-900 tracking-tight leading-tight">
                        {{ $business->name }}
                    </h1>
                    <span id="publishBadge" class="text-[11px] font-bold px-2 py-0.5 rounded-full {{ $website->status === 'published' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-amber-100 text-amber-800 border border-amber-200' }}">
                        {{ ucfirst($website->status) }}
                    </span>
                </div>
                <span class="text-xs text-slate-500 flex items-center gap-1.5">
                    <i class="fa-solid fa-location-dot text-slate-400 text-[10px]"></i> {{ $business->city ?: 'Location not specified' }} &bull;
                    <span class="text-indigo-600 font-medium">{{ $business->category ?: 'Business' }}</span>
                </span>
            </div>
        </div>

        <!-- Viewport Switcher -->
        <div class="hidden md:flex items-center bg-slate-100 p-1 rounded-xl border border-slate-200">
            <button type="button" @click="device = 'desktop'" :class="device === 'desktop' ? 'bg-white shadow-xs text-indigo-600 font-bold' : 'text-slate-500 hover:text-slate-800'" class="px-3 py-1 text-xs rounded-lg transition-all flex items-center gap-1.5">
                <i class="fa-solid fa-desktop"></i> Desktop
            </button>
            <button type="button" @click="device = 'tablet'" :class="device === 'tablet' ? 'bg-white shadow-xs text-indigo-600 font-bold' : 'text-slate-500 hover:text-slate-800'" class="px-3 py-1 text-xs rounded-lg transition-all flex items-center gap-1.5">
                <i class="fa-solid fa-tablet-screen-button"></i> Tablet
            </button>
            <button type="button" @click="device = 'mobile'" :class="device === 'mobile' ? 'bg-white shadow-xs text-indigo-600 font-bold' : 'text-slate-500 hover:text-slate-800'" class="px-3 py-1 text-xs rounded-lg transition-all flex items-center gap-1.5">
                <i class="fa-solid fa-mobile-screen"></i> Mobile
            </button>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center space-x-2.5">
            <a href="{{ route('site.show', $website->slug) }}" target="_blank" class="px-3 py-1.5 text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-lg shadow-xs flex items-center gap-1.5 transition-colors">
                <i class="fa-solid fa-arrow-up-right-from-square text-slate-400"></i>
                <span class="hidden sm:inline">Preview Live</span>
            </a>

            <button type="button" @click="showThemeModal = true" class="px-3 py-1.5 text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 rounded-lg shadow-xs flex items-center gap-1.5 transition-colors">
                <i class="fa-solid fa-palette text-indigo-500"></i>
                <span class="hidden sm:inline">Theme</span>
            </button>

            <button type="button" @click="publishWebsite()" :disabled="publishing" class="px-4 py-1.5 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-sm flex items-center gap-1.5 transition-all">
                <i class="fa-solid" :class="publishing ? 'fa-spinner fa-spin' : 'fa-globe'"></i>
                <span x-text="publishing ? 'Publishing...' : 'Publish Website'"></span>
            </button>
        </div>
    </div>

    <!-- Main Studio Split Body -->
    <div class="flex-1 flex overflow-hidden">

        <!-- Left Column: Controls & Inspector -->
        <div class="w-full md:w-[420px] lg:w-[460px] bg-white border-r border-slate-200 flex flex-col shrink-0 overflow-y-auto">

            <!-- Edge Cases & Alerts Accordion/Cards -->
            <div class="p-4 space-y-3 border-b border-slate-100 bg-slate-50/50">

                <!-- 1. Several Businesses With Same Name (Disambiguation) -->
                @if($multipleCandidates && count($candidates) > 1)
                    <div class="bg-amber-50 border border-amber-300/80 rounded-xl p-3.5 text-xs text-amber-900 shadow-xs">
                        <div class="flex items-start space-x-2 font-bold mb-1">
                            <i class="fa-solid fa-code-branch text-amber-600 text-sm mt-0.5"></i>
                            <span>Several Businesses with Same Name Detected</span>
                        </div>
                        <p class="text-amber-800 leading-relaxed mb-2.5">
                            We found multiple locations or candidates for "{{ $business->name }}". Please confirm your specific location or branch:
                        </p>
                        <div class="space-y-1.5">
                            @foreach($candidates as $cand)
                                <div class="bg-white/90 p-2 rounded-lg border border-amber-200 flex items-center justify-between">
                                    <div class="truncate mr-2">
                                        <div class="font-bold text-slate-800 truncate">{{ $cand['title'] }}</div>
                                        <div class="text-[10px] text-slate-500 truncate">{{ $cand['snippet'] }}</div>
                                    </div>
                                    <span class="text-[10px] bg-amber-100 text-amber-800 px-2 py-0.5 rounded-sm font-semibold shrink-0">Match</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- 2. Sources That Disagree (Discrepancies Resolution) -->
                @if($openDiscrepancies->count() > 0)
                    <div class="bg-rose-50 border border-rose-200 rounded-xl p-3.5 text-xs text-rose-900 shadow-xs">
                        <div class="flex items-start space-x-2 font-bold mb-1">
                            <i class="fa-solid fa-triangle-exclamation text-rose-600 text-sm mt-0.5"></i>
                            <span>Sources Disagree on Business Data</span>
                        </div>
                        <p class="text-rose-800 leading-relaxed mb-3">
                            Different sources gave contradictory facts. Following our Golden Rule ("Never invent facts"), please select the correct one:
                        </p>
                        @foreach($openDiscrepancies as $disc)
                            <div class="bg-white p-3 rounded-lg border border-rose-200 mb-2 last:mb-0">
                                <span class="font-bold uppercase tracking-wider text-[10px] text-slate-500 block mb-1">
                                    Conflicting {{ ucfirst($disc->field_name) }}
                                </span>
                                <div class="grid grid-cols-2 gap-2 mt-2">
                                    <form action="{{ route('discrepancies.resolve', $disc->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="chosen_value" value="{{ $disc->source_a_value }}">
                                        <button type="submit" class="w-full text-left p-2 rounded-md border border-slate-200 hover:border-indigo-400 hover:bg-indigo-50/50 transition-all text-xs">
                                            <span class="text-[10px] text-slate-400 block truncate">{{ $disc->source_a_name }}</span>
                                            <strong class="text-slate-800 truncate block">{{ $disc->source_a_value }}</strong>
                                            <span class="text-[10px] text-indigo-600 font-bold mt-1 block">Choose This &rarr;</span>
                                        </button>
                                    </form>

                                    <form action="{{ route('discrepancies.resolve', $disc->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="chosen_value" value="{{ $disc->source_b_value }}">
                                        <button type="submit" class="w-full text-left p-2 rounded-md border border-slate-200 hover:border-indigo-400 hover:bg-indigo-50/50 transition-all text-xs">
                                            <span class="text-[10px] text-slate-400 block truncate">{{ $disc->source_b_name }}</span>
                                            <strong class="text-slate-800 truncate block">{{ $disc->source_b_value }}</strong>
                                            <span class="text-[10px] text-indigo-600 font-bold mt-1 block">Choose This &rarr;</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- 3. Social Sites That Block Scraping (Graceful fallback notice) -->
                @if($blockedSources->count() > 0)
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-3 text-xs text-blue-900 shadow-xs">
                        <div class="flex items-center space-x-2 font-bold mb-1">
                            <i class="fa-solid fa-shield-cat text-blue-600"></i>
                            <span>Social Media Crawl Notice</span>
                        </div>
                        @foreach($blockedSources as $bs)
                            <p class="text-blue-800 leading-relaxed text-[11px]">
                                &bull; {{ $bs->source_name }}: {{ $bs->status_message }}
                            </p>
                        @endforeach
                    </div>
                @endif

                <!-- 4. Prompt Injection Defense Alert -->
                @if($promptInjectionAlerts->count() > 0)
                    <div class="bg-purple-50 border border-purple-200 rounded-xl p-3 text-xs text-purple-900 shadow-xs">
                        <div class="flex items-center space-x-2 font-bold mb-1">
                            <i class="fa-solid fa-user-secret text-purple-600"></i>
                            <span>Prompt Injection / Hidden Instruction Defanged</span>
                        </div>
                        <p class="text-purple-800 text-[11px] leading-relaxed">
                            Hidden instructions were detected in uploaded file <strong>{{ $promptInjectionAlerts->first()->source_name }}</strong>. Our safety shield neutralized the commands and instructed Gemini to disregard them.
                        </p>
                    </div>
                @endif

                <!-- 5. Golden Rule: Missing or Uncertain Facts -->
                @if(!empty($business->missing_or_uncertain_facts))
                    <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-3.5 text-xs text-indigo-950 shadow-xs">
                        <div class="flex items-center space-x-2 font-bold mb-1 text-indigo-900">
                            <i class="fa-solid fa-circle-question text-indigo-600 text-sm"></i>
                            <span>Golden Rule: Owner Clarification Needed</span>
                        </div>
                        <p class="text-indigo-800 leading-relaxed text-[11px] mb-2">
                            To ensure 100% factual accuracy without hallucination, please answer:
                        </p>
                        @foreach($business->missing_or_uncertain_facts as $uf)
                            <form action="{{ route('businesses.answerUncertain', $business->id) }}" method="POST" class="bg-white p-2.5 rounded-lg border border-indigo-200/80 mb-2 last:mb-0">
                                @csrf
                                <input type="hidden" name="field" value="{{ $uf['field'] ?? '' }}">
                                <span class="font-bold text-slate-800 block mb-1 text-xs">{{ $uf['question'] ?? 'Please clarify' }}</span>
                                <div class="flex gap-1.5 mt-1">
                                    <input type="text" name="answer" required placeholder="Type your answer here..." class="flex-1 px-2.5 py-1 text-xs border border-slate-300 rounded-md focus:ring-1 focus:ring-indigo-500 focus:outline-hidden">
                                    <button type="submit" class="px-2.5 py-1 bg-indigo-600 text-white rounded-md text-xs font-bold hover:bg-indigo-700">Save</button>
                                </div>
                            </form>
                        @endforeach
                    </div>
                @endif

            </div>

            <!-- Sections List -->
            <div class="p-4 flex-1">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">
                        Page Sections ({{ $website->sections->count() }})
                    </h2>
                    <span class="text-[11px] text-slate-400">Click to edit or regenerate</span>
                </div>

                <div class="space-y-2.5" id="sectionsContainer">
                    @foreach($website->sections as $section)
                        <div class="bg-white border border-slate-200 rounded-xl p-3.5 shadow-xs hover:border-slate-300 transition-all" data-section-id="{{ $section->id }}">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center space-x-2.5">
                                    <div class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xs shrink-0">
                                        <i class="fa-solid fa-layer-group"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold text-sm text-slate-900 capitalize">{{ $section->title ?: $section->section_type }}</div>
                                        <span class="text-[10px] text-slate-400 uppercase tracking-wider font-semibold">{{ $section->section_type }} section</span>
                                    </div>
                                </div>

                                <div class="flex items-center space-x-1">
                                    <!-- Visibility Toggle -->
                                    <button type="button" @click="toggleVisibility({{ $section->id }})" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-md hover:bg-slate-100" title="Toggle visibility">
                                        <i class="fa-solid" :class="{{ $section->is_visible ? 'true' : 'false' }} ? 'fa-eye text-emerald-600' : 'fa-eye-slash text-slate-300'"></i>
                                    </button>

                                    <!-- Regenerate AI -->
                                    <button type="button" @click="openRegenerateModal({{ $section->id }}, '{{ addslashes($section->title ?: $section->section_type) }}')" class="p-1.5 text-indigo-600 hover:text-indigo-800 rounded-md hover:bg-indigo-50" title="Regenerate this section with Gemini AI">
                                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                                    </button>

                                    <!-- Quick Edit Modal -->
                                    <button type="button" @click="openEditModal({{ json_encode($section) }})" class="p-1.5 text-slate-500 hover:text-slate-800 rounded-md hover:bg-slate-100" title="Edit content">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Generation Log Info -->
            @if($business->logs->isNotEmpty())
                <div class="p-4 border-t border-slate-200 bg-slate-50 text-xs text-slate-500">
                    <span class="font-bold text-slate-700 block mb-1">AI Generation Status</span>
                    <div class="flex items-center justify-between text-[11px]">
                        <span>Model: <strong>{{ $business->logs->first()->model_used }}</strong></span>
                        <span class="px-2 py-0.5 rounded-full {{ $business->logs->first()->status === 'success' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }} font-bold">
                            {{ $business->logs->first()->status }}
                        </span>
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Column: Live Responsive Website Preview -->
        <div class="flex-1 bg-slate-200/60 flex items-center justify-center p-4 sm:p-6 overflow-hidden relative">
            <div class="h-full w-full flex items-center justify-center">
                <div class="h-full bg-white shadow-2xl rounded-2xl overflow-hidden border border-slate-300/80 transition-all duration-300 flex flex-col"
                     :class="{
                         'w-full max-w-full': device === 'desktop',
                         'w-[768px]': device === 'tablet',
                         'w-[375px]': device === 'mobile'
                     }">
                    <!-- Device Frame Top Bar -->
                    <div class="bg-slate-100 border-b border-slate-200 px-4 py-2 flex items-center justify-between text-xs text-slate-500 shrink-0">
                        <div class="flex items-center space-x-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-400 inline-block"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-400 inline-block"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 inline-block"></span>
                        </div>
                        <div class="bg-white border border-slate-200 px-3 py-1 rounded-md text-[11px] font-mono text-slate-600 truncate max-w-xs">
                            https://yourdomain.com/site/{{ $website->slug }}
                        </div>
                        <button type="button" @click="refreshIframe()" class="hover:text-slate-800" title="Refresh Preview">
                            <i class="fa-solid fa-rotate-right"></i>
                        </button>
                    </div>

                    <!-- Live Iframe -->
                    <iframe id="previewIframe" src="{{ route('site.show', $website->slug) }}" class="flex-1 w-full h-full border-0"></iframe>
                </div>
            </div>
        </div>

    </div>

    <!-- 1. AI Section Regenerate Modal -->
    <div x-show="showRegenerateModal" x-cloak class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200" @click.outside="showRegenerateModal = false">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center">
                        <i class="fa-solid fa-wand-magic-sparkles text-sm"></i>
                    </div>
                    <h3 class="font-extrabold text-base text-slate-900">Regenerate Section with Gemini AI</h3>
                </div>
                <button type="button" @click="showRegenerateModal = false" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <p class="text-xs text-slate-600 mb-4 leading-relaxed">
                Tell Gemini how you would like to improve or rewrite the <strong x-text="regeneratingSectionName"></strong> section.
            </p>

            <form @submit.prevent="submitRegenerate()">
                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Your Instruction for AI</label>
                    <textarea x-model="regenerateInstruction" rows="4" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:outline-hidden" placeholder="e.g. Make the headline punchier and emphasize our award-winning organic menu..."></textarea>
                </div>

                <div class="flex justify-end space-x-2">
                    <button type="button" @click="showRegenerateModal = false" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-lg">Cancel</button>
                    <button type="submit" :disabled="regenerating" class="px-5 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-sm flex items-center gap-1.5">
                        <i class="fa-solid" :class="regenerating ? 'fa-spinner fa-spin' : 'fa-wand-magic-sparkles'"></i>
                        <span x-text="regenerating ? 'Regenerating...' : 'Regenerate Now'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 2. Manual Edit Section Modal -->
    <div x-show="showEditModal" x-cloak class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200" @click.outside="showEditModal = false">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-extrabold text-base text-slate-900">Edit Section Content</h3>
                <button type="button" @click="showEditModal = false" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form @submit.prevent="submitManualEdit()">
                <div class="space-y-4 mb-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Title</label>
                        <input type="text" x-model="editForm.title" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Subtitle / Tag</label>
                        <input type="text" x-model="editForm.subtitle" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Raw Content JSON</label>
                        <textarea x-model="editForm.contentJson" rows="7" class="w-full px-3 py-2 font-mono text-xs border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-hidden bg-slate-50"></textarea>
                    </div>
                </div>

                <div class="flex justify-end space-x-2">
                    <button type="button" @click="showEditModal = false" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-lg">Cancel</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-sm">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 3. Theme Customizer Modal -->
    <div x-show="showThemeModal" x-cloak class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200" @click.outside="showThemeModal = false">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-extrabold text-base text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-palette text-indigo-600"></i> Customize Theme & Colors
                </h3>
                <button type="button" @click="showThemeModal = false" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="space-y-4 mb-6 text-sm">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Primary Brand Color</label>
                    <div class="flex items-center space-x-3">
                        <input type="color" x-model="themeConfig.primary_color" class="w-10 h-10 rounded-lg border border-slate-300 p-0.5 cursor-pointer">
                        <input type="text" x-model="themeConfig.primary_color" class="flex-1 px-3 py-2 text-xs font-mono border border-slate-300 rounded-lg">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Typography Style</label>
                    <select x-model="themeConfig.heading_font" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg">
                        <option value="Plus Jakarta Sans">Modern Sans (Plus Jakarta Sans)</option>
                        <option value="Playfair Display">Warm & Elegant Serif (Playfair Display)</option>
                        <option value="Inter">Clean & Minimal (Inter)</option>
                        <option value="Space Grotesk">Tech & Bold (Space Grotesk)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Border Radius</label>
                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" @click="themeConfig.border_radius = '0.25rem'" :class="themeConfig.border_radius === '0.25rem' ? 'bg-indigo-50 border-indigo-600 text-indigo-700' : 'border-slate-300'" class="p-2 border rounded-md text-xs font-bold">Square</button>
                        <button type="button" @click="themeConfig.border_radius = '0.5rem'" :class="themeConfig.border_radius === '0.5rem' ? 'bg-indigo-50 border-indigo-600 text-indigo-700' : 'border-slate-300'" class="p-2 border rounded-md text-xs font-bold">Smooth</button>
                        <button type="button" @click="themeConfig.border_radius = '1rem'" :class="themeConfig.border_radius === '1rem' ? 'bg-indigo-50 border-indigo-600 text-indigo-700' : 'border-slate-300'" class="p-2 border rounded-md text-xs font-bold">Rounded</button>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-2">
                <button type="button" @click="showThemeModal = false" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-lg">Cancel</button>
                <button type="button" @click="saveTheme()" class="px-5 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-sm">Apply Theme</button>
            </div>
        </div>
    </div>

    <!-- 4. Publish Success Modal -->
    <div x-show="showPublishModal" x-cloak class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 text-center shadow-2xl border border-slate-200">
            <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center mx-auto mb-4 text-2xl shadow-sm">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <h3 class="font-extrabold text-xl text-slate-900 mb-1">Website Published!</h3>
            <p class="text-xs text-slate-600 mb-5">Your website is live and publicly accessible at:</p>

            <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl mb-6 flex items-center justify-between">
                <a :href="publishedUrl" target="_blank" class="text-xs font-mono font-bold text-indigo-600 truncate hover:underline" x-text="publishedUrl"></a>
                <button type="button" @click="copyPublishedUrl()" class="text-xs bg-white border border-slate-300 px-2.5 py-1 rounded-md text-slate-700 hover:bg-slate-100 font-semibold shrink-0">
                    <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                </button>
            </div>

            <div class="flex justify-center space-x-3">
                <button type="button" @click="showPublishModal = false" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-lg">Close</button>
                <a :href="publishedUrl" target="_blank" class="px-5 py-2 text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-sm inline-flex items-center gap-1.5">
                    Visit Public Site <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>
            </div>
        </div>
    </div>

</div>

<script>
function editorApp() {
    return {
        device: 'desktop',
        publishing: false,
        showPublishModal: false,
        publishedUrl: '{{ route('site.show', $website->slug) }}',
        copied: false,

        showThemeModal: false,
        themeConfig: {
            primary_color: '{{ $website->theme['primary_color'] ?? '#4f46e5' }}',
            heading_font: '{{ $website->theme['heading_font'] ?? 'Plus Jakarta Sans' }}',
            border_radius: '{{ $website->theme['border_radius'] ?? '0.5rem' }}'
        },

        showRegenerateModal: false,
        regenerating: false,
        regeneratingSectionId: null,
        regeneratingSectionName: '',
        regenerateInstruction: '',

        showEditModal: false,
        editForm: {
            sectionId: null,
            title: '',
            subtitle: '',
            contentJson: ''
        },

        refreshIframe() {
            const iframe = document.getElementById('previewIframe');
            iframe.src = iframe.src.split('?')[0] + '?t=' + new Date().getTime();
        },

        toggleVisibility(sectionId) {
            fetch(`/api/sections/${sectionId}/toggle-visibility`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            }).then(r => r.json()).then(data => {
                this.refreshIframe();
            });
        },

        openRegenerateModal(id, name) {
            this.regeneratingSectionId = id;
            this.regeneratingSectionName = name;
            this.regenerateInstruction = '';
            this.showRegenerateModal = true;
        },

        submitRegenerate() {
            this.regenerating = true;
            fetch(`/api/sections/${this.regeneratingSectionId}/regenerate`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ instruction: this.regenerateInstruction })
            })
            .then(r => r.json())
            .then(data => {
                this.regenerating = false;
                this.showRegenerateModal = false;
                if (data.success) {
                    this.refreshIframe();
                } else {
                    alert('Regeneration error: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(err => {
                this.regenerating = false;
                alert('Request failed: ' + err.message);
            });
        },

        openEditModal(section) {
            this.editForm.sectionId = section.id;
            this.editForm.title = section.title || '';
            this.editForm.subtitle = section.subtitle || '';
            this.editForm.contentJson = JSON.stringify(section.content || {}, null, 2);
            this.showEditModal = true;
        },

        submitManualEdit() {
            let parsed = {};
            try {
                parsed = JSON.parse(this.editForm.contentJson);
            } catch (e) {
                alert('Invalid JSON in content: ' + e.message);
                return;
            }

            fetch(`/api/sections/${this.editForm.sectionId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    title: this.editForm.title,
                    subtitle: this.editForm.subtitle,
                    content: parsed
                })
            })
            .then(r => r.json())
            .then(data => {
                this.showEditModal = false;
                this.refreshIframe();
            });
        },

        saveTheme() {
            fetch(`/api/websites/{{ $website->id }}/theme`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ theme: this.themeConfig })
            })
            .then(r => r.json())
            .then(data => {
                this.showThemeModal = false;
                this.refreshIframe();
            });
        },

        publishWebsite() {
            this.publishing = true;
            fetch(`/api/websites/{{ $website->id }}/publish`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(r => r.json())
            .then(data => {
                this.publishing = false;
                if (data.success) {
                    this.publishedUrl = data.public_url;
                    this.showPublishModal = true;
                    document.getElementById('publishBadge').innerText = 'Published';
                    document.getElementById('publishBadge').className = 'text-[11px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200';
                }
            });
        },

        copyPublishedUrl() {
            navigator.clipboard.writeText(this.publishedUrl);
            this.copied = true;
            setTimeout(() => this.copied = false, 2500);
        }
    }
}
</script>
@endsection
