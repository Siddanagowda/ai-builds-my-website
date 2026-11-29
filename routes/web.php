<?php

use App\Http\Controllers\WebsiteBuilderController;
use Illuminate\Support\Facades\Route;

// 1. Landing page & Intake Form
Route::get('/', [WebsiteBuilderController::class, 'index'])->name('builder.index');
Route::post('/build', [WebsiteBuilderController::class, 'store'])->name('builder.store');

// 2. Studio / Editor
Route::get('/editor/{slug}', [WebsiteBuilderController::class, 'edit'])->name('builder.edit');

// 3. API Actions for Live Editor
Route::put('/api/sections/{section}', [WebsiteBuilderController::class, 'updateSection'])->name('sections.update');
Route::post('/api/sections/{section}/regenerate', [WebsiteBuilderController::class, 'regenerateSection'])->name('sections.regenerate');
Route::post('/api/sections/{section}/toggle-visibility', [WebsiteBuilderController::class, 'toggleVisibility'])->name('sections.toggleVisibility');
Route::post('/api/websites/{website}/reorder', [WebsiteBuilderController::class, 'reorderSections'])->name('websites.reorder');
Route::post('/api/websites/{website}/theme', [WebsiteBuilderController::class, 'updateTheme'])->name('websites.updateTheme');
Route::post('/api/websites/{website}/publish', [WebsiteBuilderController::class, 'publish'])->name('websites.publish');

// 4. Edge Case Resolution (Discrepancies & Uncertainties)
Route::post('/discrepancies/{discrepancy}/resolve', [WebsiteBuilderController::class, 'resolveDiscrepancy'])->name('discrepancies.resolve');
Route::post('/businesses/{business}/answer-uncertain', [WebsiteBuilderController::class, 'answerUncertainFact'])->name('businesses.answerUncertain');

// 5. Public Published Website URL
Route::get('/site/{slug}', [WebsiteBuilderController::class, 'showPublic'])->name('site.show');
