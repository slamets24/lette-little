<?php

$public = __DIR__.'/public';
$uri = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
$file = realpath($public.$uri);
if ($uri !== '/' && $file !== false && str_starts_with($file, realpath($public).DIRECTORY_SEPARATOR) && is_file($file)) {
    return false;
}

foreach (['framework/views', 'framework/cache/data', 'framework/sessions', 'logs', 'app/private'] as $directory) {
    $path = __DIR__.'/storage/'.$directory;
    if (! is_dir($path)) {
        mkdir($path, 0775, true);
    }
}

require $public.'/index.php';
