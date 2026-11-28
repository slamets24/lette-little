<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Send apex and plain-HTTP visits to the canonical origin in one 301.
 *
 * Active only when `app.canonical_url` is set (production). Only the bare
 * domain and the canonical host itself are touched, so platform hosts used
 * for health checks keep working.
 *
 * The scheme comes from Request::isSecure(), which honours X-Forwarded-Proto
 * because every proxy is trusted (bootstrap/app.php). A visit without that
 * header counts as HTTP unless it reached PHP over TLS, so a TLS-terminating
 * proxy in front of the app must send X-Forwarded-Proto or every visit to
 * the canonical host would be redirected to itself.
 */
class RedirectToCanonicalHost
{
    private const HEALTH_CHECK_PATH = 'up';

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
        if (! $request->isMethodSafe() || $request->is(self::HEALTH_CHECK_PATH)) {
            return false;
        }

        $canonicalHost = (string) parse_url($canonicalUrl, PHP_URL_HOST);
        $host = $request->getHost();

        if ($host === $this->bareDomain($canonicalHost) && $host !== $canonicalHost) {
            return true;
        }

        return $host === $canonicalHost && ! $request->isSecure();
    }

    private function bareDomain(string $host): string
    {
        return str_starts_with($host, 'www.') ? substr($host, 4) : $host;
    }
}
