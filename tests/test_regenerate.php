<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$business = App\Models\Business::first();
$heroSection = $business->website->sections()->where('section_type', 'hero')->first();
$gemini = app(App\Services\GeminiService::class);

echo "Original Hero Title: " . $heroSection->title . "\n";
echo "Original Headline: " . ($heroSection->content['headline'] ?? '') . "\n";

$instruction = "Make the headline ultra-punchy, mention 48-hour authentic Neapolitan sourdough fermentation, and make the primary CTA button 'Order Online for Pickup'.";

echo "\nCalling Gemini to regenerate Hero section with instruction...\n";
try {
    $updated = $gemini->regenerateSection($heroSection, $instruction, $business);
    echo "Regenerated Hero Title: " . $updated->title . "\n";
    echo "Regenerated Headline: " . ($updated->content['headline'] ?? '') . "\n";
    echo "Regenerated Primary CTA: " . json_encode($updated->content['primary_cta'] ?? []) . "\n";
    echo "SUCCESS: Section-level regeneration verified!\n";
} catch (Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
