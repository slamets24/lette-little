<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CanonicalRedirectTest extends TestCase
{
    use RefreshDatabase;

    private const CANONICAL_URL = 'https://www.lettelittle.com';

    private const SERVED = null;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.canonical_url' => self::CANONICAL_URL]);
    }

    /**
     * Each case: URL, X-Forwarded-Proto sent by the edge (null for none),
     * and the expected redirect with CANONICAL_FORCE_HTTPS off and on
     * (null when the page is served without a redirect).
     *
     * @return array<string, array{string, ?string, ?string, ?string}>
     */
    public static function redirectMatrix(): array
    {
        return [
            'http bare domain' => ['http://lettelittle.com/x', 'http', 'https://www.lettelittle.com/x', 'https://www.lettelittle.com/x'],
            'http bare domain keeps path and query' => ['http://lettelittle.com/shop?q=dress&size=0-3M', 'http', 'https://www.lettelittle.com/shop?q=dress&size=0-3M', 'https://www.lettelittle.com/shop?q=dress&size=0-3M'],
            'http bare domain without a forwarded scheme' => ['http://lettelittle.com/x', null, 'https://www.lettelittle.com/x', 'https://www.lettelittle.com/x'],
            'https bare domain keeps the query' => ['https://lettelittle.com/shop?q=dress&size=0-3M', 'https', 'https://www.lettelittle.com/shop?q=dress&size=0-3M', 'https://www.lettelittle.com/shop?q=dress&size=0-3M'],
            'http www' => ['http://www.lettelittle.com/about', 'http', self::SERVED, 'https://www.lettelittle.com/about'],
            'http www without a forwarded scheme' => ['http://www.lettelittle.com/about', null, self::SERVED, 'https://www.lettelittle.com/about'],
            'canonical origin' => ['https://www.lettelittle.com/about', 'https', self::SERVED, self::SERVED],
            'canonical origin over tls without a proxy' => ['https://www.lettelittle.com/about', null, self::SERVED, self::SERVED],
            'platform host' => ['http://0vhliwt31x35.id.wasmer.app/about', 'http', self::SERVED, self::SERVED],
            'health check on the bare domain' => ['http://lettelittle.com/up', 'http', self::SERVED, self::SERVED],
            'health check on www' => ['http://www.lettelittle.com/up', null, self::SERVED, self::SERVED],
        ];
    }

    #[DataProvider('redirectMatrix')]
    public function test_redirect_matrix_with_forced_https_off(string $url, ?string $forwardedProto, ?string $whenOff, ?string $whenOn): void
    {
        $this->assertRedirectsTo($this->visit($url, $forwardedProto, forceHttps: false), $whenOff);
    }

    #[DataProvider('redirectMatrix')]
    public function test_redirect_matrix_with_forced_https_on(string $url, ?string $forwardedProto, ?string $whenOff, ?string $whenOn): void
    {
        $this->assertRedirectsTo($this->visit($url, $forwardedProto, forceHttps: true), $whenOn);
    }

    public function test_forced_https_is_off_by_default(): void
    {
        $this->assertFalse(config('app.canonical_force_https'));
    }

    public function test_unsafe_methods_are_not_redirected(): void
    {
        config(['app.canonical_force_https' => true]);

        $response = $this->withHeaders(['X-Forwarded-Proto' => 'http'])
            ->post('http://lettelittle.com/payments/midtrans/webhook', []);

        $this->assertNotSame(301, $response->getStatusCode());
        $this->assertNotSame(301, $this->post('http://www.lettelittle.com/payments/midtrans/webhook', [])->getStatusCode());
    }

    public function test_api_and_webhook_paths_are_never_redirected(): void
    {
        config(['app.canonical_force_https' => true]);

        foreach (['/api/webhooks/shopee', '/webhooks/biteship', '/payments/midtrans/webhook'] as $path) {
            $this->assertNotSame(301, $this->visit('http://lettelittle.com'.$path, 'http', forceHttps: true)->getStatusCode(), $path);
            $this->assertNotSame(301, $this->visit('http://www.lettelittle.com'.$path, 'http', forceHttps: true)->getStatusCode(), $path);
        }
    }

    public function test_redirect_is_disabled_without_a_canonical_url(): void
    {
        config(['app.canonical_url' => null, 'app.canonical_force_https' => true]);

        $this->visit('http://lettelittle.com/about', 'http', forceHttps: true)->assertOk();
    }

    private function visit(string $url, ?string $forwardedProto, bool $forceHttps): TestResponse
    {
        config(['app.canonical_force_https' => $forceHttps]);
        $headers = $forwardedProto === null ? [] : ['X-Forwarded-Proto' => $forwardedProto];

        return $this->withHeaders($headers)->get($url);
    }

    private function assertRedirectsTo(TestResponse $response, ?string $expected): void
    {
        if ($expected === self::SERVED) {
            $response->assertOk();

            return;
        }

        $response->assertStatus(301)->assertRedirect($expected);
    }
}
