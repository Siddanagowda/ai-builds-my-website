<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Discrepancy;
use App\Models\Website;
use App\Models\WebsiteSection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class WebsiteBuilderTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('AI Builds My Website');
        $response->assertSee('Business Identity');
    }

    public function test_intake_form_creates_business_and_redirects_to_editor(): void
    {
        $csvContent = "Item Name,Price,Description\nTeeth Whitening,$299,Professional dental whitening\nRoutine Checkup,$99,Full cleaning and exam\n";
        $file = UploadedFile::fake()->createWithContent('dental_pricing.csv', $csvContent);

        $response = $this->post('/build', [
            'business_name' => 'Apex Smile Dental Studio',
            'city' => 'Austin, TX',
            'category' => 'Dental Clinic',
            'phone' => '+1 (512) 555-4321',
            'email' => 'care@apexsmiledental.com',
            'files' => [$file],
        ]);

        $business = Business::where('slug', 'apex-smile-dental-studio-austin-tx')->first();
        $this->assertNotNull($business);

        $response->assertRedirect(route('builder.edit', $business->slug));

        $this->assertDatabaseHas('businesses', [
            'name' => 'Apex Smile Dental Studio',
            'city' => 'Austin, TX',
        ]);

        $this->assertDatabaseHas('websites', [
            'business_id' => $business->id,
        ]);

        $this->assertTrue($business->website->sections()->count() >= 5);
    }

    public function test_public_website_renders_successfully(): void
    {
        $business = Business::create([
            'name' => 'Test Coffee Roasters',
            'slug' => 'test-coffee-roasters',
            'city' => 'Portland, OR',
            'category' => 'Artisan Cafe',
            'phone' => '+1 (503) 555-0123',
        ]);

        $website = Website::create([
            'business_id' => $business->id,
            'slug' => $business->slug,
            'title' => 'Test Coffee Roasters - Official Site',
            'status' => 'published',
            'theme' => [
                'primary_color' => '#d97706',
                'heading_font' => 'Playfair Display',
            ],
        ]);

        WebsiteSection::create([
            'website_id' => $website->id,
            'section_type' => 'hero',
            'section_order' => 0,
            'title' => 'Test Coffee Roasters',
            'content' => [
                'headline' => 'Freshly Roasted Beans Daily',
                'subheadline' => 'Crafted with ethical passion in Portland.',
            ],
            'is_visible' => true,
        ]);

        $response = $this->get('/site/test-coffee-roasters');
        $response->assertStatus(200);
        $response->assertSee('Freshly Roasted Beans Daily');
        $response->assertSee('Test Coffee Roasters');
    }

    public function test_studio_editor_renders_with_discrepancies(): void
    {
        $business = Business::create([
            'name' => 'Dental Care Studio',
            'slug' => 'dental-care-studio',
            'city' => 'Austin, TX',
        ]);

        $website = Website::create([
            'business_id' => $business->id,
            'slug' => $business->slug,
            'title' => 'Dental Care Studio',
            'status' => 'draft',
        ]);

        Discrepancy::create([
            'business_id' => $business->id,
            'field_name' => 'phone',
            'source_a_name' => 'Google Listing',
            'source_a_value' => '(512) 555-1111',
            'source_b_name' => 'Uploaded PDF',
            'source_b_value' => '(512) 555-2222',
            'status' => 'open',
        ]);

        $response = $this->get('/editor/dental-care-studio');
        $response->assertStatus(200);
        $response->assertSee('Sources Disagree on Business Data');
        $response->assertSee('(512) 555-1111');
        $response->assertSee('(512) 555-2222');
    }

    public function test_publishing_website_via_api(): void
    {
        $business = Business::create([
            'name' => 'Sunset Yoga',
            'slug' => 'sunset-yoga',
        ]);

        $website = Website::create([
            'business_id' => $business->id,
            'slug' => $business->slug,
            'title' => 'Sunset Yoga',
            'status' => 'draft',
        ]);

        $response = $this->postJson("/api/websites/{$website->id}/publish");
        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertEquals('published', $website->fresh()->status);
    }
}
