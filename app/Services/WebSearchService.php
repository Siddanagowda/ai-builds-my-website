<?php

namespace App\Services;

use App\Models\Business;
use App\Models\BusinessSource;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WebSearchService
{
    /**
     * Search the web for a business and discover web presence and candidates.
     */
    public function searchBusiness(Business $business): array
    {
        $query = trim($business->name . ' ' . ($business->city ?? ''));
        $results = [];
        $candidates = [];

        // 1. Search using DuckDuckGo HTML / Instant Answers API (no API key required, reliable public search)
        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            ])->timeout(8)->get('https://html.duckduckgo.com/html/', [
                'q' => $query,
            ]);

            if ($response->successful()) {
                $html = $response->body();
                $results = $this->parseDuckDuckGoResults($html);
            }
        } catch (\Throwable $e) {
            Log::warning("DuckDuckGo web search request failed: " . $e->getMessage());
        }

        // 2. Disambiguation Check: Detect if there are several businesses with the same name
        $nameLower = strtolower($business->name);
        foreach ($results as $res) {
            $titleLower = strtolower($res['title']);
            if (str_contains($titleLower, $nameLower)) {
                $candidates[] = [
                    'title' => $res['title'],
                    'snippet' => $res['snippet'],
                    'url' => $res['url'],
                    'city' => $business->city,
                ];
            }
        }

        $hasMultipleCandidates = count($candidates) > 1;

        // 3. Save top search results as a verified BusinessSource
        if (!empty($results)) {
            $topResultsText = "Web Search Findings for '{$query}':\n\n";
            foreach (array_slice($results, 0, 5) as $idx => $r) {
                $topResultsText .= ($idx + 1) . ". " . $r['title'] . "\nURL: " . $r['url'] . "\nSnippet: " . $r['snippet'] . "\n\n";
            }

            BusinessSource::updateOrCreate([
                'business_id' => $business->id,
                'source_type' => 'web_search',
            ], [
                'source_name' => "Web Search: {$query}",
                'source_url_or_path' => $results[0]['url'] ?? null,
                'raw_content' => $topResultsText,
                'extracted_data' => [
                    'query' => $query,
                    'total_results' => count($results),
                    'top_results' => array_slice($results, 0, 5),
                    'multiple_candidates_detected' => $hasMultipleCandidates,
                    'candidates' => $candidates,
                ],
                'status' => 'parsed',
            ]);
        }

        return [
            'results' => $results,
            'candidates' => $candidates,
            'has_multiple_candidates' => $hasMultipleCandidates,
        ];
    }

    /**
     * Parse organic search results from DuckDuckGo HTML.
     */
    protected function parseDuckDuckGoResults(string $html): array
    {
        $results = [];

        // Match result snippets in DDG HTML: <a class="result__url" ...> or <h2 class="result__title">
        if (preg_match_all('/<div class="result\s+results_links[^>]*>.*?<a class="result__url"[^>]+href="([^"]+)".*?<a class="result__snippet[^>]*>(.*?)<\/a>/is', $html, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $rawUrl = $match[1];
                // Extract actual target url from DuckDuckGo redirect /l/?uddg=...
                $url = $this->decodeDdgUrl($rawUrl);
                $snippet = strip_tags(html_entity_decode($match[2]));

                // Extract title
                $title = 'Web Result';
                if (preg_match('/<a class="result__a"[^>]*>(.*?)<\/a>/is', $match[0], $tMatch)) {
                    $title = strip_tags(html_entity_decode($tMatch[1]));
                }

                if ($url && !str_contains($url, 'duckduckgo.com')) {
                    $results[] = [
                        'title' => trim($title),
                        'url' => trim($url),
                        'snippet' => trim($snippet),
                    ];
                }
            }
        }

        // Secondary fallback parser if classes differ
        if (empty($results)) {
            if (preg_match_all('/<a[^>]+class="[^"]*result__snippet[^"]*"[^>]*>(.*?)<\/a>/is', $html, $snippetMatches)) {
                foreach ($snippetMatches[1] as $idx => $snip) {
                    $results[] = [
                        'title' => 'Discovered Business Link #' . ($idx + 1),
                        'url' => 'https://duckduckgo.com/?q=' . urlencode('result'),
                        'snippet' => trim(strip_tags(html_entity_decode($snip))),
                    ];
                }
            }
        }

        return $results;
    }

    /**
     * Decode DuckDuckGo redirect url.
     */
    protected function decodeDdgUrl(string $url): string
    {
        if (str_contains($url, 'uddg=')) {
            parse_str(parse_url($url, PHP_URL_QUERY) ?? '', $queryParams);
            if (!empty($queryParams['uddg'])) {
                return urldecode($queryParams['uddg']);
            }
        }
        return $url;
    }
}
