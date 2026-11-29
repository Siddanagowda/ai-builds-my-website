<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Businesses
        Schema::create('businesses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('city')->nullable();
            $table->string('category')->nullable();
            $table->text('tagline')->nullable();
            $table->longText('description')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->json('opening_hours')->nullable();
            $table->json('social_links')->nullable();
            $table->string('logo_url')->nullable();
            $table->json('extracted_facts')->nullable();
            $table->json('missing_or_uncertain_facts')->nullable();
            $table->timestamps();
        });

        // 2. Business Sources (PDFs, price lists, photos, URLs, social links, search results)
        Schema::create('business_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->string('source_type'); // 'url', 'pdf', 'price_list', 'photo', 'web_search', 'google_business'
            $table->string('source_name');
            $table->text('source_url_or_path')->nullable();
            $table->longText('raw_content')->nullable();
            $table->json('extracted_data')->nullable();
            $table->string('status')->default('pending'); // 'pending', 'parsed', 'failed', 'blocked'
            $table->text('status_message')->nullable();
            $table->boolean('has_prompt_injection_flags')->default(false);
            $table->json('injection_details')->nullable();
            $table->timestamps();
        });

        // 3. Discrepancies (Sources disagreeing e.g. different phone numbers, addresses, opening hours)
        Schema::create('discrepancies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->string('field_name'); // 'phone', 'address', 'hours', 'email', 'name'
            $table->string('source_a_name');
            $table->text('source_a_value');
            $table->string('source_b_name');
            $table->text('source_b_value');
            $table->text('explanation')->nullable();
            $table->string('status')->default('open'); // 'open', 'resolved', 'ignored'
            $table->text('resolved_value')->nullable();
            $table->timestamps();
        });

        // 4. Websites
        Schema::create('websites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('meta_description')->nullable();
            $table->json('theme')->nullable(); // primary_color, secondary_color, font_family, vibe, border_radius, etc.
            $table->json('navigation')->nullable();
            $table->string('status')->default('draft'); // 'draft', 'published'
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        // 5. Website Sections
        Schema::create('website_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('website_id')->constrained()->cascadeOnDelete();
            $table->string('section_type'); // 'hero', 'about', 'services', 'features', 'testimonials', 'gallery', 'faq', 'contact', 'footer'
            $table->integer('section_order')->default(0);
            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->json('content'); // Rich section content specific to section type
            $table->json('settings')->nullable(); // Section specific layout/color settings
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        // 6. Generation Logs
        Schema::create('generation_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action_type'); // 'initial_build', 'regenerate_section', 'clarification_update'
            $table->string('model_used')->nullable();
            $table->longText('prompt_preview')->nullable();
            $table->longText('raw_response')->nullable();
            $table->string('status'); // 'success', 'fallback_used', 'failed'
            $table->text('error_message')->nullable();
            $table->integer('execution_time_ms')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('generation_logs');
        Schema::dropIfExists('website_sections');
        Schema::dropIfExists('websites');
        Schema::dropIfExists('discrepancies');
        Schema::dropIfExists('business_sources');
        Schema::dropIfExists('businesses');
    }
};
