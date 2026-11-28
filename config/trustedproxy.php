<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Trusted Proxies
    |--------------------------------------------------------------------------
    |
    | The proxies whose X-Forwarded-For and X-Forwarded-Proto headers the app
    | believes, read by Laravel's TrustProxies middleware. Use a comma
    | separated list of IP addresses or CIDR ranges, or "*" to trust the
    | proxy that connects to PHP, which is the Wasmer edge in production.
    | Only those two headers are trusted (bootstrap/app.php), so a client
    | cannot change the host or port of generated URLs.
    |
    */

    'proxies' => env('TRUSTED_PROXIES', '*'),

];
