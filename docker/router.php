<?php

/**
 * Router for PHP's built-in web server in local development (`php -S ... docker/router.php`).
 *
 * The built-in server sends static files without any cache headers, so the browser fetched the
 * font and CSS again on every click and drew each page with a fallback font for a moment
 * (text jumped in width). Vite gives built files a content hash in their name
 * (app-ChKeQsID.css), so they can be cached for a year: a change produces a new name.
 */
$public = dirname(__DIR__).'/public';
$path = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$file = realpath($public.$path);

if ($path !== '/' && $file !== false && is_file($file) && str_starts_with($file, $public)) {
    if (! str_starts_with($path, '/build/assets/')) {
        return false; // other public files: the built-in server sends them as before
    }

    // Headers set before `return false` are dropped, so hashed build files are sent from here.
    $types = ['css' => 'text/css; charset=UTF-8', 'js' => 'text/javascript; charset=UTF-8', 'woff2' => 'font/woff2', 'svg' => 'image/svg+xml', 'png' => 'image/png'];
    header('Content-Type: '.($types[pathinfo($file, PATHINFO_EXTENSION)] ?? 'application/octet-stream'));
    header('Content-Length: '.filesize($file));
    header('Cache-Control: public, max-age=31536000, immutable');
    readfile($file);

    return true;
}

// Everything else is a Laravel route.
$_SERVER['SCRIPT_FILENAME'] = $public.'/index.php';
$_SERVER['SCRIPT_NAME'] = '/index.php';

require $public.'/index.php';
