<?php

namespace App\Services;

use Illuminate\Encryption\Encrypter;

class DeploymentReadiness
{
    /**
     * @param  array<string, mixed>  $configuration
     * @return list<string>
     */
    public function failures(array $configuration): array
    {
        $failures = [];
        $application = $configuration['app'] ?? [];
        if (($application['env'] ?? null) !== 'production' || ($application['debug'] ?? true)) {
            $failures[] = 'Set APP_ENV=production and APP_DEBUG=false.';
        }
        $key = (string) ($application['key'] ?? '');
        if (str_starts_with($key, 'base64:')) {
            $key = base64_decode(substr($key, 7), true);
        }
        if (! is_string($key) || ! Encrypter::supported($key, $application['cipher'] ?? 'AES-256-CBC')) {
            $failures[] = 'APP_KEY must be a valid key for the configured cipher.';
        }
        $appUrl = parse_url((string) ($application['url'] ?? ''));
        if (! is_array($appUrl) || ($appUrl['scheme'] ?? '') !== 'https' || empty($appUrl['host'])) {
            $failures[] = 'APP_URL must be an HTTPS URL.';
        }
        $database = $configuration['database'] ?? [];
        if (($database['default'] ?? null) !== 'pgsql') {
            $failures[] = 'DB_CONNECTION must be pgsql for this deployment.';
        }
        $postgres = $database['connections']['pgsql'] ?? [];
        $pooled = $this->postgresUrl($postgres['url'] ?? null, $postgres['sslmode'] ?? null);
        if ($pooled === null) {
            $failures[] = 'DATABASE_URL (or DB_URL) must contain PostgreSQL credentials, a database, and required TLS.';
        }
        $direct = $this->postgresUrl($configuration['deployment']['database_direct_url'] ?? null, $postgres['sslmode'] ?? null);
        if ($direct === null || str_contains((string) ($direct['host'] ?? ''), '-pooler')) {
            $failures[] = 'DATABASE_URL_UNPOOLED must contain the direct PostgreSQL URL with required TLS.';
        } elseif ($pooled !== null && (($direct['path'] ?? null) !== ($pooled['path'] ?? null) || str_replace('-pooler', '', $pooled['host']) !== $direct['host'])) {
            $failures[] = 'Application and migration URLs must point to the same PostgreSQL database.';
        }
        if ($configuration['inertia']['ssr']['enabled'] ?? false) {
            $failures[] = 'Set INERTIA_SSR_ENABLED=false for the PHP-only Wasmer runtime.';
        }
        $filesystems = $configuration['filesystems'] ?? [];
        foreach (['image_disk', 'content_disk', 'payment_proof_disk'] as $purpose) {
            $name = $filesystems[$purpose] ?? null;
            $disk = $filesystems['disks'][$name] ?? [];
            $driver = $disk['driver'] ?? null;
            if ($driver === 's3') {
                foreach (['key', 'secret', 'bucket', 'region'] as $field) {
                    if (empty($disk[$field])) {
                        $failures[] = "Configure {$purpose} S3 {$field}.";
                    }
                }
                if (! empty($disk['endpoint']) && (parse_url($disk['endpoint'], PHP_URL_SCHEME) !== 'https')) {
                    $failures[] = "Configure an HTTPS endpoint for {$purpose}.";
                }
                if ($purpose === 'payment_proof_disk' && ($disk['visibility'] ?? 'private') !== 'private') {
                    $failures[] = 'Payment proofs require private storage visibility.';
                }
            } elseif ($driver === 'google') {
                foreach (['clientId', 'clientSecret', 'refreshToken'] as $field) {
                    if (empty($disk[$field])) {
                        $failures[] = "Configure {$purpose} Google Drive {$field}.";
                    }
                }
            } else {
                $failures[] = "Configure durable S3 or Google Drive storage for {$purpose}.";
            }
        }

        return $failures;
    }

    /** @return array<string, mixed>|null */
    private function postgresUrl(mixed $url, mixed $sslmode): ?array
    {
        if (! is_string($url) || $url === '') {
            return null;
        }
        $parts = parse_url($url);
        if (! is_array($parts) || ! in_array($parts['scheme'] ?? '', ['postgres', 'postgresql'], true) || empty($parts['host']) || empty($parts['user']) || empty($parts['pass']) || empty(trim($parts['path'] ?? '', '/'))) {
            return null;
        }
        parse_str($parts['query'] ?? '', $query);

        return in_array($query['sslmode'] ?? $sslmode, ['require', 'verify-ca', 'verify-full'], true) ? $parts : null;
    }
}
