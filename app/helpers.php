<?php

use App\Support\Landing;

if (! function_exists('setting')) {
    /**
     * Lee un ajuste de la landing (tabla settings, con caché).
     */
    function setting(string $key, ?string $default = null): ?string
    {
        return Landing::setting($key, $default);
    }
}
