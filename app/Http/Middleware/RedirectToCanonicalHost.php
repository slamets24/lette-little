<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Send apex visits, and optionally plain-HTTP visits, to the canonical
 * origin in one 301.
 *
 * Active only when `app.canonical_url` is set (production). Only the bare
 * domain and the canonical host itself are touched, so platform hosts used
 * for health checks keep working. The API and webhooks are never redirected.
 *
 * Redirecting plain HTTP on the canonical host is opt-in through
 * `app.canonical_force_https`. The scheme comes from Request::isSecure(),
 * which honours X-Forwarded-Proto from trusted proxies (bootstrap/app.php).
 * A visit without that header counts as HTTP unless it reached PHP over TLS,
 * so the option must stay off until the TLS-terminating edge is known to send
 * the header, or every visit to the canonical host would redirect to itself.
 */
class RedirectToCanonicalHost
{
    private const EXCLUDED_PATHS = ['up', 'api/*', 'webhooks/*', 'payments/midtrans/webhook'];

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $canonicalUrl = config('app.canonical_url');

        if (! $canonicalUrl || ! $this->shouldRedirect($request, $canonicalUrl)) {
            return $next($request);
        }

        return redirect()->away(rtrim($canonicalUrl, '/').$request->getRequestUri(), Response::HTTP_MOVED_PERMANENTLY);
    }

    private function shouldRedirect(Request $request, string $canonicalUrl): bool
    {
        if (! $request->isMethodSafe() || $request->is(...self::EXCLUDED_PATHS)) {
            return false;
        }

        $canonicalHost = (string) parse_url($canonicalUrl, PHP_URL_HOST);
        $host = $request->getHost();

        if ($host === $this->bareDomain($canonicalHost) && $host !== $canonicalHost) {
            return true;
        }

        return $host === $canonicalHost
            && ! $request->isSecure()
            && (bool) config('app.canonical_force_https');
    }

    private function bareDomain(string $host): string
    {
        return str_starts_with($host, 'www.') ? substr($host, 4) : $host;
    }
}
