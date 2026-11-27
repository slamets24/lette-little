<?php

use App\Services\DeploymentReadiness;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Output\ConsoleOutput;

require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

$failures = app(DeploymentReadiness::class)->failures(config()->all());
if ($failures !== []) {
    foreach ($failures as $failure) {
        fwrite(STDERR, $failure.PHP_EOL);
    }
    exit(1);
}

if (config('database.default') === 'pgsql') {
    $url = config('deployment.database_direct_url');
    if (! is_string($url) || $url === '' || str_contains((string) parse_url($url, PHP_URL_HOST), '-pooler')) {
        fwrite(STDERR, "Set DATABASE_URL_UNPOOLED to the direct PostgreSQL connection before migrating.\n");
        exit(1);
    }
    config(['database.connections.pgsql.url' => $url]);
    DB::purge('pgsql');
}

exit($kernel->call('migrate', ['--force' => true, '--no-interaction' => true], new ConsoleOutput));
