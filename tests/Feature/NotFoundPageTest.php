<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class NotFoundPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_unknown_page_renders_the_branded_not_found_page(): void
    {
        $this->get('/this-page-does-not-exist')
            ->assertNotFound()
            ->assertInertia(fn (Assert $page) => $page
                ->component('NotFound')
                ->where('seo.robots', 'noindex, nofollow')
                ->has('cart.count')
            );
    }

    public function test_missing_category_renders_the_branded_not_found_page(): void
    {
        $this->get('/shop/category/does-not-exist')
            ->assertNotFound()
            ->assertInertia(fn (Assert $page) => $page->component('NotFound'));
    }

    public function test_json_requests_still_receive_a_json_not_found_response(): void
    {
        $this->getJson('/this-page-does-not-exist')
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }

    public function test_api_requests_still_receive_a_json_not_found_response(): void
    {
        $this->get('/api/this-endpoint-does-not-exist')
            ->assertNotFound()
            ->assertHeader('content-type', 'application/json');
    }
}
