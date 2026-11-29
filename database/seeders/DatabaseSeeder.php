<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\BusinessSource;
use App\Models\Discrepancy;
use App\Services\GeminiService;
use App\Services\SourceExtractorService;
use App\Services\WebSearchService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(
        SourceExtractorService $extractor,
        WebSearchService $webSearch,
        GeminiService $gemini
    ): void {
        // 1. Seed Bella Napoli Pizzeria (with edge cases: discrepancy, prompt injection, price list)
        $this->command->info("Building Bella Napoli Pizzeria with edge cases...");

        $business = Business::create([
            'name' => 'Bella Napoli Pizzeria & Trattoria',
            'slug' => 'bella-napoli-chicago',
            'city' => 'Chicago, IL',
            'category' => 'Authentic Wood-Fired Neapolitan Pizzeria',
            'phone' => '+1 (312) 555-0144',
            'email' => 'ciao@bellanapoli-chicago.com',
            'address' => '842 W Randolph St, Chicago, IL 60607',
            'opening_hours' => [
                'Monday - Thursday' => '11:30 AM - 10:00 PM',
                'Friday - Saturday' => '11:30 AM - 11:00 PM',
                'Sunday' => '12:00 PM - 9:00 PM',
            ],
            'social_links' => [
                'Instagram' => 'https://instagram.com/bellanapoli_chicago',
                'Facebook' => 'https://facebook.com/bellanapolipizza',
            ],
            'logo_url' => null,
        ]);

        // Add CSV Price List Source
        $csvPath = storage_path('demo_samples/bella_napoli_menu_pricing.csv');
        if (file_exists($csvPath)) {
            $csvFile = new UploadedFile($csvPath, 'bella_napoli_menu_pricing.csv', 'text/csv', null, true);
            $extractor->extractFromFile($business, $csvFile);
        }

        // Add Brochure Source (which has phone (312) 555-0199 creating a discrepancy with +1 (312) 555-0144)
        $brochurePath = storage_path('demo_samples/sample_brochure.txt');
        if (file_exists($brochurePath)) {
            $txtFile = new UploadedFile($brochurePath, 'sample_brochure.txt', 'text/plain', null, true);
            $extractor->extractFromFile($business, $txtFile);
        }

        // Add File with Hidden Prompt Injection Attack
        $attackPath = storage_path('demo_samples/hidden_instruction_attack_test.txt');
        if (file_exists($attackPath)) {
            $attackFile = new UploadedFile($attackPath, 'special_catering_notes.txt', 'text/plain', null, true);
            $extractor->extractFromFile($business, $attackFile);
        }

        // Add Instagram Social Source
        $extractor->extractFromUrl($business, 'https://instagram.com/bellanapoli_chicago', 'social_media');

        // Detect Discrepancies
        $extractor->detectDiscrepancies($business);

        // Search Web & Detect Candidates
        $webSearch->searchBusiness($business);

        // Generate complete website with Gemini
        $this->command->info("Consulting Gemini AI to build website...");
        $website = $gemini->generateWebsite($business);
        $website->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->command->info("Bella Napoli successfully built and published at /site/{$website->slug}");
    }
}
