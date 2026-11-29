<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\BusinessSource;
use App\Models\Discrepancy;
use App\Models\Website;
use App\Models\WebsiteSection;
use App\Services\GeminiService;
use App\Services\SourceExtractorService;
use App\Services\WebSearchService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WebsiteBuilderController extends Controller
{
    protected SourceExtractorService $extractor;
    protected WebSearchService $webSearch;
    protected GeminiService $gemini;

    public function __construct(
        SourceExtractorService $extractor,
        WebSearchService $webSearch,
        GeminiService $gemini
    ) {
        $this->extractor = $extractor;
        $this->webSearch = $webSearch;
        $this->gemini = $gemini;
    }

    /**
     * Landing page: Form to input business details, files, and links.
     */
    public function index()
    {
        $recentWebsites = Website::with('business')
            ->latest()
            ->take(8)
            ->get();

        return view('builder.index', compact('recentWebsites'));
    }

    /**
     * Process all inputs, extract sources, search web, run AI, and save to MySQL.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'city' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'website_url' => 'nullable|url|max:500',
            'google_business_url' => 'nullable|string|max:1000',
            'social_links' => 'nullable|string', // comma or newline separated
            'files.*' => 'nullable|file|max:20480', // up to 20MB files
        ]);

        // 1. Create Business in MySQL
        $slug = Str::slug($validated['business_name']);
        if ($validated['city']) {
            $slug .= '-' . Str::slug($validated['city']);
        }
        // Ensure slug uniqueness
        $baseSlug = $slug;
        $counter = 1;
        while (Business::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . (++$counter);
        }

        $business = Business::create([
            'name' => $validated['business_name'],
            'slug' => $slug,
            'city' => $validated['city'] ?? null,
            'category' => $validated['category'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
        ]);

        // 2. Extract from uploaded files (PDF, Price Lists, Photos)
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                if ($file->isValid()) {
                    $this->extractor->extractFromFile($business, $file);
                }
            }
        }

        // 3. Extract from Links (Official site, Google Business listing)
        if (!empty($validated['website_url'])) {
            $this->extractor->extractFromUrl($business, $validated['website_url'], 'url');
        }

        if (!empty($validated['google_business_url'])) {
            $this->extractor->extractFromUrl($business, $validated['google_business_url'], 'google_business');
        }

        // 4. Extract from Social media links (handles blocked scraping gracefully)
        if (!empty($validated['social_links'])) {
            $urls = preg_split('/[\r\n,]+/', $validated['social_links']);
            foreach ($urls as $url) {
                $trimmed = trim($url);
                if (filter_var($trimmed, FILTER_VALIDATE_URL) || preg_match('/^[a-zA-Z0-9.\-_]+\.[a-zA-Z]{2,}/', $trimmed)) {
                    $this->extractor->extractFromUrl($business, $trimmed, 'social_media');
                }
            }
        }

        // 5. Search the web (finds online presence and checks for multiple businesses with same name)
        $searchData = $this->webSearch->searchBusiness($business);

        // 6. Cross-source Discrepancy Detection (phone, email, etc.)
        $this->extractor->detectDiscrepancies($business);

        // 7. Use Gemini AI to create complete website (with graceful fallback if AI down)
        $website = $this->gemini->generateWebsite($business);

        return redirect()->route('builder.edit', $business->slug)
            ->with('success', 'Website successfully built by AI! You can now review, edit, regenerate sections, and publish.');
    }

    /**
     * Studio / Live Editor: Edit sections, customize theme, resolve discrepancies, regenerate with AI.
     */
    public function edit(string $slug)
    {
        $business = Business::with([
            'sources',
            'discrepancies',
            'website.sections',
            'logs' => fn($q) => $q->latest()->take(5),
        ])->where('slug', $slug)->firstOrFail();

        $website = $business->website;
        if (!$website) {
            $website = $this->gemini->generateWebsite($business);
        }

        $openDiscrepancies = $business->discrepancies()->where('status', 'open')->get();
        $promptInjectionAlerts = $business->sources()->where('has_prompt_injection_flags', true)->get();
        $blockedSources = $business->sources()->where('status', 'blocked')->get();
        $webSearchSource = $business->sources()->where('source_type', 'web_search')->first();
        $multipleCandidates = $webSearchSource?->extracted_data['multiple_candidates_detected'] ?? false;
        $candidates = $webSearchSource?->extracted_data['candidates'] ?? [];

        return view('builder.edit', compact(
            'business',
            'website',
            'openDiscrepancies',
            'promptInjectionAlerts',
            'blockedSources',
            'multipleCandidates',
            'candidates'
        ));
    }

    /**
     * Update section content manually.
     */
    public function updateSection(Request $request, WebsiteSection $section)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'content' => 'required|array',
        ]);

        $section->update($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Section updated successfully.',
                'section' => $section,
            ]);
        }

        return back()->with('success', 'Section updated successfully.');
    }

    /**
     * Regenerate an individual section using Gemini AI with user instructions.
     */
    public function regenerateSection(Request $request, WebsiteSection $section)
    {
        $validated = $request->validate([
            'instruction' => 'required|string|max:1000',
        ]);

        $business = $section->website->business;

        try {
            $updated = $this->gemini->regenerateSection($section, $validated['instruction'], $business);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Section regenerated with AI!',
                    'section' => $updated,
                ]);
            }

            return back()->with('success', 'Section regenerated successfully with Gemini AI.');
        } catch (\Throwable $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'AI regeneration failed: ' . $e->getMessage(),
                ], 500);
            }
            return back()->with('error', 'AI regeneration failed: ' . $e->getMessage());
        }
    }

    /**
     * Toggle section visibility.
     */
    public function toggleVisibility(WebsiteSection $section)
    {
        $section->update([
            'is_visible' => !$section->is_visible,
        ]);

        return response()->json([
            'success' => true,
            'is_visible' => $section->is_visible,
        ]);
    }

    /**
     * Reorder sections.
     */
    public function reorderSections(Request $request, Website $website)
    {
        $order = $request->input('order', []); // array of section IDs in new order
        foreach ($order as $index => $id) {
            WebsiteSection::where('id', $id)
                ->where('website_id', $website->id)
                ->update(['section_order' => $index]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Update website theme (colors, fonts, vibe).
     */
    public function updateTheme(Request $request, Website $website)
    {
        $theme = $request->input('theme', []);
        $currentTheme = $website->theme ?: [];
        $mergedTheme = array_merge($currentTheme, $theme);

        $website->update(['theme' => $mergedTheme]);

        return response()->json([
            'success' => true,
            'theme' => $mergedTheme,
        ]);
    }

    /**
     * Resolve a discrepancy (e.g. choose source A or source B for phone number).
     */
    public function resolveDiscrepancy(Request $request, Discrepancy $discrepancy)
    {
        $validated = $request->validate([
            'chosen_value' => 'required|string|max:500',
        ]);

        $discrepancy->update([
            'status' => 'resolved',
            'resolved_value' => $validated['chosen_value'],
        ]);

        // Update the business record and website contact section if it was phone or email
        $business = $discrepancy->business;
        if ($discrepancy->field_name === 'phone') {
            $business->update(['phone' => $validated['chosen_value']]);
            $contactSection = $business->website->sections()->where('section_type', 'contact')->first();
            if ($contactSection) {
                $content = $contactSection->content;
                $content['phone'] = $validated['chosen_value'];
                $contactSection->update(['content' => $content]);
            }
        } elseif ($discrepancy->field_name === 'email') {
            $business->update(['email' => $validated['chosen_value']]);
            $contactSection = $business->website->sections()->where('section_type', 'contact')->first();
            if ($contactSection) {
                $content = $contactSection->content;
                $content['email'] = $validated['chosen_value'];
                $contactSection->update(['content' => $content]);
            }
        }

        return back()->with('success', "Discrepancy for '{$discrepancy->field_name}' successfully resolved.");
    }

    /**
     * Answer an uncertain fact flagged by the Golden Rule.
     */
    public function answerUncertainFact(Request $request, Business $business)
    {
        $field = $request->input('field');
        $answer = $request->input('answer');

        $missing = $business->missing_or_uncertain_facts ?: [];
        $filtered = array_values(array_filter($missing, fn($item) => ($item['field'] ?? '') !== $field));

        $business->update([
            'missing_or_uncertain_facts' => $filtered,
        ]);

        return back()->with('success', "Clarification saved for '{$field}'.");
    }

    /**
     * Publish website to a public URL.
     */
    public function publish(Website $website)
    {
        $website->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        $publicUrl = route('site.show', $website->slug);

        return response()->json([
            'success' => true,
            'public_url' => $publicUrl,
            'published_at' => $website->published_at->toFormattedDateString(),
        ]);
    }

    /**
     * Public page view for the published website.
     */
    public function showPublic(string $slug)
    {
        $website = Website::with(['business', 'sections' => fn($q) => $q->where('is_visible', true)])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('builder.public_site', compact('website'));
    }
}
