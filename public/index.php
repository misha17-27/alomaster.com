<?php
/*
 * ALOMaster.com — the single entry point of the public site (pages, API, sitemap, installer).
 * public/ is the web root; the code lives one level up and is never reachable from the browser.
 * Local test server:  php -S 127.0.0.1:8090 -t public public/index.php
 */

// local test server: real files (CSS, JS, pictures, admin/) are served as they are
if (PHP_SAPI === 'cli-server') {
    $uri = rawurldecode((string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH));
    $file = __DIR__ . $uri;
    if ($uri !== '/' && realpath($file) !== __FILE__ && !str_contains($uri, '..')
        && (is_file($file) || (str_ends_with($uri, '/') && is_file($file . 'index.php')))) {
        return false;
    }
}

require dirname(__DIR__) . '/app/site/router.php';
