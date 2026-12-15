<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('Build your future in pharmacy at')
            ->assertSee('aria-roledescription="carousel"', false)
            ->assertSee('data-slide-next', false)
            ->assertSee('Bachelor of Pharmacy')
            ->assertSee('Pharmacy Council of India');
    }

    public function test_the_shared_header_opens_the_accessible_admissions_panel(): void
    {
        $this->get('/about-us')
            ->assertOk()
            ->assertSee('data-admissions-open', false)
            ->assertSee('aria-controls="admissions-drawer"', false)
            ->assertSee('<dialog', false)
            ->assertSee('aria-labelledby="admissions-drawer-title"', false)
            ->assertSee('aria-controls="site-menu"', false)
            ->assertSee('aria-controls="site-search"', false)
            ->assertSee('Send an enquiry');
    }

    public function test_search_dialog_lists_local_pharmacy_pages(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('Search Rathinam Pharmacy')
            ->assertSee('data-search-item', false)
            ->assertSee(route('pages.show', 'academics'), false)
            ->assertSee(route('pages.show', 'faculty-details'), false);
    }

    public function test_every_imported_college_page_is_available(): void
    {
        $catalog = json_decode(
            file_get_contents(resource_path('data/college-pages.json')),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        foreach ($catalog['pages'] as $page) {
            $this->get('/'.$page['slug'])
                ->assertOk()
                ->assertSee($page['title']);
        }
    }

    public function test_unknown_college_pages_return_a_not_found_response(): void
    {
        $this->get('/not-a-college-page')->assertNotFound();
    }

    public function test_imported_page_content_preserves_unicode_punctuation(): void
    {
        $this->get('/about-us')
            ->assertOk()
            ->assertSee('“Education is the fundamental and most significant element in nation-building”');
    }
}
