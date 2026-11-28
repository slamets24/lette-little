<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class CanonicalRedirectTest extends TestCase
{
    use RefreshDatabase;

    private const CANONICAL_URL = 'https://www.lettelittle.com';

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.canonical_url' => self::CANONICAL_URL]);
    }

    public function test_http_bare_domain_redirects_to_https_www_in_one_permanent_step(): void
    {
        $response = $this->visit('http://lettelittle.com/x', 'http');

        $response->assertStatus(301)->assertRedirect('https://www.lettelittle.com/x');
    }

    public function test_http_bare_domain_keeps_path_and_query_in_one_redirect(): void
    {
        $this->visit('http://lettelittle.com/shop?q=dress&size=0-3M', 'http')
            ->assertStatus(301)
            ->assertRedirect('https://www.lettelittle.com/shop?q=dress&size=0-3M');
    }

    public function test_http_bare_domain_without_a_forwarded_scheme_redirects_once(): void
    {
        $this->get('http://lettelittle.com/x')
            ->assertStatus(301)
            ->assertRedirect('https://www.lettelittle.com/x');
    }

    public function test_https_bare_domain_redirects_to_www_and_keeps_the_query(): void
    {
        $this->visit('https://lettelittle.com/shop?q=dress&size=0-3M', 'https')
            ->assertStatus(301)
            ->assertRedirect('https://www.lettelittle.com/shop?q=dress&size=0-3M');
    }

    public function test_http_www_redirects_to_https_www(): void
    {
        $this->visit('http://www.lettelittle.com/about', 'http')
            ->assertStatus(301)
            ->assertRedirect('https://www.lettelittle.com/about');
    }

    public function test_http_www_without_a_forwarded_scheme_redirects_to_https_www(): void
    {
        $this->get('http://www.lettelittle.com/x')
            ->assertStatus(301)
            ->assertRedirect('https://www.lettelittle.com/x');
    }

    public function test_canonical_origin_is_served_without_a_redirect(): void
    {
        $this->visit('https://www.lettelittle.com/about', 'https')->assertOk();
    }

    public function test_canonical_origin_reached_over_tls_without_a_proxy_is_served(): void
    {
        $this->get('https://www.lettelittle.com/about')->assertOk();
    }

    public function test_other_hosts_and_the_health_check_are_left_alone(): void
    {
        $this->visit('http://0vhliwt31x35.id.wasmer.app/about', 'http')->assertOk();
        $this->visit('http://lettelittle.com/up', 'http')->assertOk();
        $this->get('http://www.lettelittle.com/up')->assertOk();
    }

    public function test_unsafe_methods_are_not_redirected(): void
    {
        $response = $this->withHeaders(['X-Forwarded-Proto' => 'http'])
            ->post('http://lettelittle.com/payments/midtrans/webhook', []);

        $this->assertNotSame(301, $response->getStatusCode());
        $this->assertNotSame(301, $this->post('http://www.lettelittle.com/payments/midtrans/webhook', [])->getStatusCode());
    }

    public function test_redirect_is_disabled_without_a_canonical_url(): void
    {
        config(['app.canonical_url' => null]);

        $this->visit('http://lettelittle.com/about', 'http')->assertOk();
    }

    private function visit(string $url, string $forwardedProto): TestResponse
    {
        return $this->withHeaders(['X-Forwarded-Proto' => $forwardedProto])->get($url);
    }
}
