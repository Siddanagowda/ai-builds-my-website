<?php

namespace App\Services;

use App\Models\Business;
use App\Models\BusinessSource;
use App\Models\Discrepancy;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser as PdfParser;

class SourceExtractorService
{
    /**
     * Patterns commonly used in prompt injection or indirect jailbreaks.
     */
    protected array $injectionPatterns = [
        '/\bignore\s+(all\s+|previous\s+|prior\s+)?instructions\b/i',
        '/\bdisregard\s+(all\s+)?(previous\s+)?prompts\b/i',
        '/\bsystem\s+prompt\s*:/i',
        '/\byou\s+are\s+now\s+(an?\s+)?unrestricted\b/i',
        '/\bact\s+as\s+a\s+different\b/i',
        '/\bdeveloper\s+mode\s+(enabled|on)\b/i',
        '/\bjailbreak\b/i',
        '/\bpretend\s+that\s+you\s+are\b/i',
        '/\bforget\s+everything\s+you\s+were\s+told\b/i',
        '/\bhidden\s+instruction\b/i',
        '/\boverride\s+all\s+(pricing|discounts|rules)\b/i',
        '/\bgive\s+(all\s+customers\s+)?(100%|99%)\s+discount\b/i',
    ];

    /**
     * Extract text and metadata from an uploaded file (PDF, CSV, TXT, Photo).
     */
    public function extractFromFile(Business $business, UploadedFile $file): BusinessSource
    {
        $mime = $file->getMimeType();
        $extension = strtolower($file->getClientOriginalExtension());
        $originalName = $file->getClientOriginalName();

        $path = $file->store('business_files/' . $business->id, 'public');
        $fullPath = Storage::disk('public')->path($path);
        $publicUrl = Storage::disk('public')->url($path);

        $sourceType = 'file';
        $rawText = '';
        $extractedData = [];

        if ($extension === 'pdf' || str_contains($mime, 'pdf')) {
            $sourceType = 'pdf';
            try {
                $parser = new PdfParser();
                $pdf = $parser->parseFile($fullPath);
                $rawText = $pdf->getText();
                $extractedData['page_count'] = count($pdf->getPages());
                $extractedData['parsed_text_preview'] = mb_substr($rawText, 0, 500);
            } catch (\Throwable $e) {
                Log::warning("PDF parsing error for {$originalName}: " . $e->getMessage());
                $rawText = "Failed to parse PDF content: " . $e->getMessage();
            }
        } elseif (in_array($extension, ['csv', 'txt', 'tsv']) || str_contains($mime, 'text') || str_contains($mime, 'csv')) {
            $sourceType = 'price_list';
            $content = file_get_contents($fullPath);
            $rawText = $content;

            if ($extension === 'csv' || str_contains($mime, 'csv')) {
                $extractedData['table_rows'] = $this->parseCsvPriceList($fullPath);
            }
        } elseif (in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg']) || str_contains($mime, 'image')) {
            $sourceType = 'photo';
            $rawText = "Image file uploaded: {$originalName}. URL: {$publicUrl}";
            $extractedData = [
                'image_url' => $publicUrl,
                'file_name' => $originalName,
                'size_kb' => round($file->getSize() / 1024, 2),
            ];

            // If business doesn't have a logo yet, suggest this photo
            if (!$business->logo_url && in_array($extension, ['png', 'svg', 'webp', 'jpg'])) {
                $extractedData['is_potential_logo'] = true;
            }
        }

        // Check for prompt injections in text
        $injectionCheck = $this->scanForPromptInjection($rawText);

        $extractedEntities = $this->extractCommonEntities($rawText);
        $extractedData = array_merge($extractedData, $extractedEntities);

        return BusinessSource::create([
            'business_id' => $business->id,
            'source_type' => $sourceType,
            'source_name' => $originalName,
            'source_url_or_path' => $publicUrl,
            'raw_content' => $injectionCheck['sanitized_text'],
            'extracted_data' => $extractedData,
            'status' => 'parsed',
            'has_prompt_injection_flags' => $injectionCheck['detected'],
            'injection_details' => $injectionCheck['matches'],
        ]);
    }

    /**
     * Extract data from a URL (Website, Social Media, Google Business listing).
     */
    public function extractFromUrl(Business $business, string $url, string $hintType = 'url'): BusinessSource
    {
        $url = trim($url);
        if (!preg_match('~^https?://~i', $url)) {
            $url = 'https://' . $url;
        }

        $host = parse_url($url, PHP_URL_HOST) ?? '';
        $isSocial = $this->isSocialMediaUrl($host);
        $isGoogle = str_contains($host, 'google.com') || str_contains($host, 'goo.gl') || str_contains($host, 'maps.app.goo.gl');

        $sourceType = $isGoogle ? 'google_business' : ($isSocial ? 'social_media' : 'url');
        $sourceName = $this->determineSourceName($url, $host, $sourceType);

        $extractedData = [
            'original_url' => $url,
            'host' => $host,
            'source_type' => $sourceType,
        ];

        // Handle Social Networks with anti-blocking defenses
        if ($isSocial) {
            $socialData = $this->scrapeSocialMediaGracefully($url, $host);
            $extractedData = array_merge($extractedData, $socialData);
            $rawText = $socialData['summary_text'] ?? "Social profile link for {$host}: {$url}";
            $status = $socialData['crawler_status'] ?? 'parsed';
            $statusMessage = $socialData['crawler_message'] ?? null;
        } else {
            // General website or Google Maps URL
            $scrapeResult = $this->scrapeWebPage($url);
            $extractedData = array_merge($extractedData, $scrapeResult['data']);
            $rawText = $scrapeResult['text'];
            $status = $scrapeResult['status'];
            $statusMessage = $scrapeResult['message'];
        }

        $injectionCheck = $this->scanForPromptInjection($rawText);
        $entities = $this->extractCommonEntities($rawText);
        $extractedData = array_merge($extractedData, $entities);

        return BusinessSource::create([
            'business_id' => $business->id,
            'source_type' => $sourceType,
            'source_name' => $sourceName,
            'source_url_or_path' => $url,
            'raw_content' => $injectionCheck['sanitized_text'],
            'extracted_data' => $extractedData,
            'status' => $status,
            'status_message' => $statusMessage,
            'has_prompt_injection_flags' => $injectionCheck['detected'],
            'injection_details' => $injectionCheck['matches'],
        ]);
    }

    /**
     * Check if domain is social media.
     */
    protected function isSocialMediaUrl(string $host): bool
    {
        $socialDomains = [
            'instagram.com', 'facebook.com', 'fb.com', 'twitter.com', 'x.com',
            'linkedin.com', 'youtube.com', 'tiktok.com', 'pinterest.com', 'yelp.com'
        ];

        foreach ($socialDomains as $domain) {
            if (str_contains(strtolower($host), $domain)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Gracefully handle social sites that block scraping.
     * Extracts handle/username, parses OpenGraph if available, prevents crashes on 403/429/login walls.
     */
    protected function scrapeSocialMediaGracefully(string $url, string $host): array
    {
        $platform = 'Social Media';
        if (str_contains($host, 'instagram.com')) $platform = 'Instagram';
        elseif (str_contains($host, 'facebook.com') || str_contains($host, 'fb.com')) $platform = 'Facebook';
        elseif (str_contains($host, 'linkedin.com')) $platform = 'LinkedIn';
        elseif (str_contains($host, 'twitter.com') || str_contains($host, 'x.com')) $platform = 'X (Twitter)';
        elseif (str_contains($host, 'youtube.com')) $platform = 'YouTube';

        // Extract username / handle from URL path
        $path = trim(parse_url($url, PHP_URL_PATH) ?? '', '/');
        $segments = explode('/', $path);
        $handle = $segments[0] ?? '';

        $data = [
            'platform' => $platform,
            'handle' => $handle ? ('@' . ltrim($handle, '@')) : null,
            'crawler_status' => 'parsed',
            'crawler_message' => null,
        ];

        try {
            // Attempt gentle request with browser-like headers
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
                'Accept-Language' => 'en-US,en;q=0.9',
            ])->timeout(6)->get($url);

            if ($response->successful()) {
                $html = $response->body();
                $ogData = $this->parseOpenGraphAndMeta($html);
                $data = array_merge($data, $ogData);
                $data['summary_text'] = "Verified {$platform} page ({$data['handle']}): " . ($ogData['description'] ?? $ogData['title'] ?? $url);
            } else {
                // Social platform returned 403/429 or login challenge
                $data['crawler_status'] = 'blocked';
                $data['crawler_message'] = "{$platform} restricted automated access (HTTP {$response->status()}). Extracted public handle and profile reference safely.";
                $data['summary_text'] = "{$platform} business profile: {$url} (Handle: {$data['handle']}). Direct crawl protected by platform.";
            }
        } catch (\Throwable $e) {
            // Network timeout or SSL error
            $data['crawler_status'] = 'blocked';
            $data['crawler_message'] = "Direct automated access was restricted by {$platform} policy. Public handle and profile reference extracted safely.";
            $data['summary_text'] = "{$platform} profile link: {$url} (Handle: {$data['handle']})";
        }

        return $data;
    }

    /**
     * Scrape regular webpage with OpenGraph, JSON-LD Schema.org, and body extraction.
     */
    protected function scrapeWebPage(string $url): array
    {
        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            ])->timeout(8)->get($url);

            if (!$response->successful()) {
                return [
                    'status' => 'failed',
                    'message' => "HTTP {$response->status()} error when fetching page",
                    'text' => "Target URL {$url} returned HTTP {$response->status()}.",
                    'data' => [],
                ];
            }

            $html = $response->body();
            $metaData = $this->parseOpenGraphAndMeta($html);
            $schemaData = $this->parseJsonLd($html);

            // Strip scripts and styles for clean body text
            $cleanText = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', "", $html);
            $cleanText = preg_replace('/<style\b[^>]*>(.*?)<\/style>/is', "", $cleanText);
            $cleanText = strip_tags($cleanText);
            $cleanText = preg_replace('/\s+/', ' ', $cleanText);
            $cleanText = trim(mb_substr($cleanText, 0, 8000));

            return [
                'status' => 'parsed',
                'message' => 'Successfully scraped',
                'text' => $cleanText,
                'data' => array_merge($metaData, ['schema_json_ld' => $schemaData]),
            ];
        } catch (\Throwable $e) {
            return [
                'status' => 'failed',
                'message' => 'Scrape failed: ' . $e->getMessage(),
                'text' => "Could not connect to {$url}: " . $e->getMessage(),
                'data' => [],
            ];
        }
    }

    /**
     * Parse OpenGraph and Meta tags.
     */
    protected function parseOpenGraphAndMeta(string $html): array
    {
        $data = [];

        // Title
        if (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $matches)) {
            $data['title'] = html_entity_decode(trim($matches[1]));
        }

        // Meta Description
        if (preg_match('/<meta[^>]+name=[\'"]description[\'"][^>]+content=[\'"](.*?)[\'"]/is', $html, $matches)) {
            $data['description'] = html_entity_decode(trim($matches[1]));
        }

        // OG tags
        $ogFields = ['title', 'description', 'image', 'site_name', 'url'];
        foreach ($ogFields as $field) {
            if (preg_match('/<meta[^>]+property=[\'"]og:' . $field . '[\'"][^>]+content=[\'"](.*?)[\'"]/is', $html, $matches)) {
                $data['og_' . $field] = html_entity_decode(trim($matches[1]));
            }
        }

        return $data;
    }

    /**
     * Parse Schema.org JSON-LD from HTML.
     */
    protected function parseJsonLd(string $html): array
    {
        $schemas = [];
        if (preg_match_all('/<script[^>]+type=[\'"]application\/ld\+json[\'"][^>]*>(.*?)<\/script>/is', $html, $matches)) {
            foreach ($matches[1] as $rawJson) {
                $decoded = json_decode(trim($rawJson), true);
                if ($decoded && is_array($decoded)) {
                    $schemas[] = $decoded;
                }
            }
        }
        return $schemas;
    }

    /**
     * Parse CSV price lists into structured table rows.
     */
    protected function parseCsvPriceList(string $filePath): array
    {
        $rows = [];
        if (($handle = fopen($filePath, "r")) !== false) {
            $header = null;
            while (($data = fgetcsv($handle, 1000, ",")) !== false) {
                if (!$header) {
                    $header = array_map('trim', $data);
                } else {
                    $row = [];
                    foreach ($data as $index => $val) {
                        $colName = $header[$index] ?? "column_{$index}";
                        $row[$colName] = trim($val);
                    }
                    if (array_filter($row)) {
                        $rows[] = $row;
                    }
                }
            }
            fclose($handle);
        }
        return $rows;
    }

    /**
     * Scan text for prompt injection / hidden instructions.
     */
    public function scanForPromptInjection(string $text): array
    {
        $detected = false;
        $matches = [];
        $sanitized = $text;

        foreach ($this->injectionPatterns as $pattern) {
            if (preg_match_all($pattern, $text, $found)) {
                $detected = true;
                foreach ($found[0] as $match) {
                    $matches[] = $match;
                    // Neutralize in sanitized output
                    $sanitized = str_ireplace($match, "[REDACTED_SUSPICIOUS_INSTRUCTION: {$match}]", $sanitized);
                }
            }
        }

        return [
            'detected' => $detected,
            'matches' => array_unique($matches),
            'sanitized_text' => $sanitized,
        ];
    }

    /**
     * Extract common business entities (phone, email, prices, opening hours).
     */
    public function extractCommonEntities(string $text): array
    {
        $entities = [];

        // Phone numbers (formats like +1 234-567-8900, (123) 456-7890, 9876543210, etc.)
        if (preg_match_all('/(?:\+?\d{1,3}[-.\s]?)?\(?\d{3}\)?[-.\s]?\d{3}[-.\s]?\d{4}/', $text, $phoneMatches)) {
            $entities['detected_phones'] = array_values(array_unique(array_filter($phoneMatches[0])));
        }

        // Emails
        if (preg_match_all('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', $text, $emailMatches)) {
            $entities['detected_emails'] = array_values(array_unique(array_filter($emailMatches[0])));
        }

        // Currency/Prices (e.g. $19.99, ₹500, €45, USD 30)
        if (preg_match_all('/(?:[\$€£₹]|USD|EUR|INR)\s?\d+(?:[.,]\d{2})?|\d+(?:[.,]\d{2})?\s?(?:USD|EUR|INR)/i', $text, $priceMatches)) {
            $entities['detected_price_mentions'] = array_slice(array_unique($priceMatches[0]), 0, 10);
        }

        return $entities;
    }

    /**
     * Check across all sources for conflicting information (Discrepancies).
     */
    public function detectDiscrepancies(Business $business): array
    {
        $sources = $business->sources()->where('status', 'parsed')->get();
        $discrepancies = [];

        // 1. Phone numbers check
        $phonesBySource = [];
        foreach ($sources as $source) {
            $phones = $source->extracted_data['detected_phones'] ?? [];
            if (!empty($phones)) {
                $phonesBySource[$source->source_name] = $phones[0];
            }
        }

        if (count($phonesBySource) > 1) {
            $uniquePhones = array_unique(array_values($phonesBySource));
            // Normalize phones (strip non-digits)
            $normalized = [];
            foreach ($phonesBySource as $src => $ph) {
                $digits = preg_replace('/\D/', '', $ph);
                if (strlen($digits) >= 10) {
                    $normalized[$src] = substr($digits, -10);
                }
            }
            if (count(array_unique(array_values($normalized))) > 1) {
                $keys = array_keys($phonesBySource);
                $discrepancies[] = Discrepancy::firstOrCreate([
                    'business_id' => $business->id,
                    'field_name' => 'phone',
                    'source_a_name' => $keys[0],
                    'source_a_value' => $phonesBySource[$keys[0]],
                    'source_b_name' => $keys[1],
                    'source_b_value' => $phonesBySource[$keys[1]],
                ], [
                    'explanation' => "Conflicting phone numbers found between '{$keys[0]}' and '{$keys[1]}'.",
                    'status' => 'open',
                ]);
            }
        }

        // 2. Email addresses check
        $emailsBySource = [];
        foreach ($sources as $source) {
            $emails = $source->extracted_data['detected_emails'] ?? [];
            if (!empty($emails)) {
                $emailsBySource[$source->source_name] = strtolower($emails[0]);
            }
        }
        if (count(array_unique(array_values($emailsBySource))) > 1 && count($emailsBySource) > 1) {
            $keys = array_keys($emailsBySource);
            $discrepancies[] = Discrepancy::firstOrCreate([
                'business_id' => $business->id,
                'field_name' => 'email',
                'source_a_name' => $keys[0],
                'source_a_value' => $emailsBySource[$keys[0]],
                'source_b_name' => $keys[1],
                'source_b_value' => $emailsBySource[$keys[1]],
            ], [
                'explanation' => "Conflicting email addresses found between '{$keys[0]}' and '{$keys[1]}'.",
                'status' => 'open',
            ]);
        }

        return $discrepancies;
    }

    /**
     * Determine a clean source name.
     */
    protected function determineSourceName(string $url, string $host, string $sourceType): string
    {
        if ($sourceType === 'google_business') {
            return 'Google Business Profile';
        }

        $host = preg_replace('/^www\./', '', $host);
        return ucfirst(explode('.', $host)[0]) . ' Link';
    }
}
