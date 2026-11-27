<?php

namespace Tests\Unit;

use App\Services\DeploymentReadiness;
use Tests\TestCase;

class DeploymentConfigTest extends TestCase
{
    public function test_production_preflight_accepts_tls_database_and_private_durable_storage(): void
    {
        $this->assertSame([], (new DeploymentReadiness)->failures($this->productionConfiguration()));
    }

    public function test_preflight_reports_missing_or_unsafe_configuration_without_printing_secrets(): void
    {
        $configuration = $this->productionConfiguration();
        $configuration['app']['key'] = 'SECRET_KEY_MUST_NOT_APPEAR';
        $configuration['app']['url'] = 'http://shop.example.invalid';
        $configuration['database']['connections']['pgsql']['url'] = 'postgresql://user:SECRET_PASSWORD_MUST_NOT_APPEAR@ep-unit-pooler.example.invalid/store?sslmode=disable';
        $configuration['deployment']['database_direct_url'] = '';
        $configuration['filesystems']['content_disk'] = 'public';
        $configuration['filesystems']['disks']['s3']['key'] = '';
        $configuration['filesystems']['disks']['s3']['visibility'] = 'public';
        $failures = (new DeploymentReadiness)->failures($configuration);
        $this->assertGreaterThanOrEqual(7, count($failures));
        $this->assertStringNotContainsString('SECRET_', implode(' ', $failures));
        $this->assertContains('Payment proofs require private storage visibility.', $failures);
        $this->assertContains('Configure durable S3 or Google Drive storage for content_disk.', $failures);
    }

    public function test_preflight_rejects_migration_url_for_another_database(): void
    {
        $configuration = $this->productionConfiguration();
        $configuration['deployment']['database_direct_url'] = 'postgresql://user:secret@different.example.invalid/another?sslmode=require';
        $this->assertContains('Application and migration URLs must point to the same PostgreSQL database.', (new DeploymentReadiness)->failures($configuration));
    }

    /** @return array<string, mixed> */
    private function productionConfiguration(): array
    {
        return [
            'app' => ['env' => 'production', 'debug' => false, 'url' => 'https://shop.example.invalid', 'key' => 'base64:'.base64_encode(str_repeat('k', 32)), 'cipher' => 'AES-256-CBC'],
            'database' => ['default' => 'pgsql', 'connections' => ['pgsql' => ['url' => 'postgresql://user:secret@ep-unit-pooler.example.invalid/store?sslmode=require', 'sslmode' => 'require']]],
            'deployment' => ['database_direct_url' => 'postgresql://user:secret@ep-unit.example.invalid/store?sslmode=require'],
            'inertia' => ['ssr' => ['enabled' => false]],
            'filesystems' => ['image_disk' => 's3', 'content_disk' => 's3', 'payment_proof_disk' => 's3', 'disks' => ['s3' => ['driver' => 's3', 'key' => 'key', 'secret' => 'secret', 'bucket' => 'assets', 'region' => 'us-east-1', 'endpoint' => 'https://storage.example.invalid', 'visibility' => 'private']]],
        ];
    }

    public function test_postgres_application_uses_pooled_url_without_using_migration_url(): void
    {
        $keys = ['DB_URL', 'DATABASE_URL', 'DATABASE_URL_UNPOOLED', 'DB_SSLMODE'];
        $original = [];
        foreach ($keys as $key) {
            $original[$key] = [$_ENV[$key] ?? null, $_SERVER[$key] ?? null, getenv($key)];
            unset($_ENV[$key], $_SERVER[$key]);
            putenv($key);
        }
        try {
            $_ENV['DATABASE_URL'] = 'postgresql://example:unused@pooled.example.invalid/store?sslmode=require';
            $_ENV['DATABASE_URL_UNPOOLED'] = 'postgresql://example:unused@direct.example.invalid/store?sslmode=require';
            $database = require config_path('database.php');
            $this->assertSame($_ENV['DATABASE_URL'], $database['connections']['pgsql']['url']);
            $this->assertSame('require', $database['connections']['pgsql']['sslmode']);
            $_ENV['DB_URL'] = 'postgresql://example:unused@override.example.invalid/store?sslmode=require';
            $database = require config_path('database.php');
            $this->assertSame($_ENV['DB_URL'], $database['connections']['pgsql']['url']);
            $this->assertSame(':memory:', $database['connections']['sqlite']['database']);
        } finally {
            foreach ($original as $key => [$env, $server, $process]) {
                unset($_ENV[$key], $_SERVER[$key]);
                if ($env !== null) {
                    $_ENV[$key] = $env;
                }
                if ($server !== null) {
                    $_SERVER[$key] = $server;
                }
                putenv($process === false ? $key : $key.'='.$process);
            }
        }
    }
}
