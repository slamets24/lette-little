<?php

use Symfony\Component\Process\Process;

require __DIR__.'/vendor/autoload.php';

if (! is_file(__DIR__.'/public/build/manifest.json')) {
    fwrite(STDERR, "Build assets first: npm ci, then npm run build:client.\n");
    exit(1);
}

$options = getopt('', ['resume:']);
$bundle = __DIR__.'/storage/app/deploy/wasmer-'.gmdate('Ymd-His').'-'.bin2hex(random_bytes(3));
if (isset($options['resume'])) {
    $bundle = realpath($options['resume']);
    $root = realpath(__DIR__.'/storage/app/deploy');
    if ($bundle === false || $root === false || ! str_starts_with(str_replace('\\', '/', $bundle), str_replace('\\', '/', $root).'/wasmer-')) {
        throw new InvalidArgumentException('Resume requires an existing Wasmer bundle inside storage/app/deploy.');
    }
}
$application = $bundle.'/app';
if (is_link($application)) {
    throw new RuntimeException('The application directory cannot be a symbolic link.');
}
if (! is_dir($application)) {
    mkdir($application, 0775, true);
}

$copy = function (string $source, string $destination) use (&$copy): void {
    if (is_link($destination)) {
        throw new RuntimeException('Deployment destinations cannot be symbolic links.');
    }
    if (is_link($source)) {
        return;
    }
    $name = basename($source);
    if (str_starts_with($name, '.env') || in_array($name, ['.git', '.aws', '.neon', 'auth.json', 'hot', 'node_modules'], true)) {
        return;
    }
    if (is_dir($source)) {
        if (! is_dir($destination)) {
            mkdir($destination, 0775, true);
        }
        foreach (new DirectoryIterator($source) as $entry) {
            if (! $entry->isDot()) {
                $copy($entry->getPathname(), $destination.'/'.$entry->getFilename());
            }
        }

        return;
    }
    if (! copy($source, $destination)) {
        throw new RuntimeException('Could not copy deployment source: '.$source);
    }
};

foreach (['app', 'config', 'database/migrations', 'public', 'resources/views', 'routes'] as $directory) {
    $copy(__DIR__.'/'.$directory, $application.'/'.$directory);
}
if (! is_dir($application.'/bootstrap/cache')) {
    mkdir($application.'/bootstrap/cache', 0775, true);
}
foreach (new DirectoryIterator(__DIR__.'/bootstrap') as $entry) {
    if ($entry->isFile()) {
        $copy($entry->getPathname(), $application.'/bootstrap/'.$entry->getFilename());
    }
}
foreach (['artisan', 'composer.json', 'composer.lock', 'deploy-migrate.php', 'deploy-preflight.php', 'wasmer-router.php'] as $file) {
    $copy(__DIR__.'/'.$file, $application.'/'.$file);
}
foreach (['framework/views', 'framework/cache/data', 'framework/sessions', 'logs', 'app/private'] as $directory) {
    if (! is_dir($application.'/storage/'.$directory)) {
        mkdir($application.'/storage/'.$directory, 0775, true);
    }
}
copy(__DIR__.'/wasmer.toml.example', $bundle.'/wasmer.toml');
copy(__DIR__.'/app.yaml.example', $bundle.'/app.yaml');

$composer = new Process(['composer', 'install', '--no-dev', '--prefer-dist', '--no-scripts', '--no-interaction'], $application);
$composer->setTimeout(null);
$composer->mustRun(fn (string $type, string $output) => fwrite($type === Process::ERR ? STDERR : STDOUT, $output));

$prune = new Process(['composer', 'run-script', 'wasmer:prune-google', '--no-interaction'], $application);
$prune->setTimeout(300);
$prune->mustRun(fn (string $type, string $output) => fwrite($type === Process::ERR ? STDERR : STDOUT, $output));

$autoload = new Process(['composer', 'dump-autoload', '--no-dev', '--no-scripts', '--no-interaction'], $application);
$autoload->setTimeout(null);
$autoload->mustRun(fn (string $type, string $output) => fwrite($type === Process::ERR ? STDERR : STDOUT, $output));

fwrite(STDOUT, "Prepared bundle: {$bundle}\nSet owner in its app.yaml. Add APP_KEY, APP_URL, pooled DATABASE_URL, direct DATABASE_URL_UNPOOLED, and private S3 storage credentials as Wasmer secrets. Validate the approved PHP runtime with: wasmer run . --entrypoint preflight --net\n");
