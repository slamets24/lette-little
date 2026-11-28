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
 * for health checks keep working. The scheme is redirected only when the
 * proxy reports the visit was HTTP, which rules out redirect loops when the
 * proxy sends no forwarding header.
 */
class RedirectToCanonicalHost
{
    private const HEALTH_CHECK_PATH = 'up';

    private const FORWARDED_PROTO_HEADER = 'X-Forwarded-Proto';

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

        return $host === $canonicalHost && $this->arrivedOverHttp($request);
    }

    private function bareDomain(string $host): string
    {
        return str_starts_with($host, 'www.') ? substr($host, 4) : $host;
    }

    private function arrivedOverHttp(Request $request): bool
    {
        return $request->headers->has(self::FORWARDED_PROTO_HEADER) && ! $request->isSecure();
    }
}
