<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$business = App\Models\Business::first();
$gemini = app(App\Services\GeminiService::class);

echo "Calling Gemini AI for business: " . $business->name . "\n";
try {
    $website = $gemini->generateWebsite($business);
    echo "Website generated successfully! Sections count: " . $website->sections()->count() . "\n";
    $log = App\Models\GenerationLog::latest()->first();
    echo "Log status: " . $log->status . " | Model: " . $log->model_used . " | Time: " . $log->execution_time_ms . "ms\n";
    foreach ($website->sections as $sec) {
        echo " - Section: " . $sec->section_type . " => " . $sec->title . "\n";
    }
} catch (Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
