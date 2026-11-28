<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class TrustedProxyTest extends TestCase
{
    private const URL_PROBE = '/_trusted-proxy-probe';

    protected function setUp(): void
    {
        parent::setUp();

        Route::get(self::URL_PROBE, fn (): string => url('/shop'));
    }

    public function test_a_forwarded_host_or_port_from_the_client_does_not_change_generated_urls(): void
    {
        $this->withHeaders(['X-Forwarded-Host' => 'evil.example', 'X-Forwarded-Port' => '8443'])
            ->get('http://www.lettelittle.com'.self::URL_PROBE)
            ->assertOk()
            ->assertContent('http://www.lettelittle.com/shop');
    }

    public function test_the_forwarded_scheme_from_a_trusted_proxy_is_honoured(): void
    {
        $this->withHeaders(['X-Forwarded-Proto' => 'https'])
            ->get('http://www.lettelittle.com'.self::URL_PROBE)
            ->assertOk()
            ->assertContent('https://www.lettelittle.com/shop');
    }

    public function test_forwarded_headers_from_an_untrusted_proxy_are_ignored(): void
    {
        config(['trustedproxy.proxies' => '10.0.0.1, 10.0.0.2']);

        $this->withHeaders(['X-Forwarded-Proto' => 'https'])
            ->get('http://www.lettelittle.com'.self::URL_PROBE)
            ->assertOk()
            ->assertContent('http://www.lettelittle.com/shop');
    }

    public function test_every_proxy_is_trusted_by_default(): void
    {
        $this->assertSame('*', config('trustedproxy.proxies'));
    }
}
