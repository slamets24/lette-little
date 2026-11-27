<?php

use App\Services\DeploymentReadiness;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

$failures = [];
if (version_compare(PHP_VERSION, '8.4.1', '<')) {
    $failures[] = 'PHP 8.4.1 or newer is required by composer.lock.';
}
foreach (['pdo_pgsql', 'openssl', 'mbstring', 'fileinfo', 'gd', 'intl', 'bcmath', 'zip'] as $extension) {
    if (! extension_loaded($extension)) {
        $failures[] = 'Missing PHP extension: '.$extension;
    }
}
if (! is_file(__DIR__.'/public/build/manifest.json')) {
    $failures[] = 'Build client assets before deployment: npm ci && npm run build:client.';
}
if (! is_file(__DIR__.'/vendor/autoload.php')) {
    $failures[] = 'Install the locked production Composer dependencies before deployment.';
}
if ($failures === []) {
    try {
        require __DIR__.'/vendor/autoload.php';
        $app = require __DIR__.'/bootstrap/app.php';
        $app->make(Kernel::class)->bootstrap();
        $failures = app(DeploymentReadiness::class)->failures(config()->all());
        foreach (['bootstrap/cache', 'storage/framework/views', 'storage/framework/cache/data', 'storage/app/private'] as $directory) {
            if (! is_dir(__DIR__.'/'.$directory) || ! is_writable(__DIR__.'/'.$directory)) {
                $failures[] = 'Deployment directory must exist and be writable: '.$directory;
            }
        }
        if (! is_dir(sys_get_temp_dir()) || ! is_writable(sys_get_temp_dir())) {
            $failures[] = 'The PHP temporary upload directory must be writable.';
        }
        if ($failures === [] && in_array('--database', $argv, true)) {
            try {
                DB::connection('pgsql')->select('select 1');
            } catch (Throwable) {
                $failures[] = 'Read-only PostgreSQL connection check failed. Verify database secrets and network access.';
            }
        }
        if ($failures === [] && in_array('--storage', $argv, true)) {
            foreach (array_unique([config('filesystems.image_disk'), config('filesystems.content_disk'), config('filesystems.payment_proof_disk')]) as $disk) {
                try {
                    Storage::disk($disk)->exists('__deployment_readiness_check__');
                } catch (Throwable) {
                    $failures[] = 'Read-only storage access check failed. Verify storage secrets and permissions.';
                }
            }
        }
    } catch (Throwable) {
        $failures[] = 'Application bootstrap failed. Verify the production configuration and locked dependencies.';
    }
}
foreach ($failures as $failure) {
    fwrite(STDERR, $failure.PHP_EOL);
}
if ($failures !== []) {
    exit(1);
}
fwrite(STDOUT, "Deployment configuration passed preflight. Optional read-only connection checks: --database --storage. No migrations or storage writes were performed.\n");
