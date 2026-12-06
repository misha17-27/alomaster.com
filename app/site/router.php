<?php
/*
 * Front controller. public/index.php hands over every request that is not a real file in public/.
 *
 *   /   /en/   /ru/                 home page in az / en / ru
 *   /xidmetler   /en/xidmetler      inner pages (list: SITE_ROUTES in app/site/helpers.php)
 *   /izleme?kod=ALM-123456          order tracking
 *   /sitemap.xml                    sitemap for search engines
 *   /api/track   /api/price-request JSON / form handlers
 *   /install                        first installation
 *
 * Old addresses (xidmetler.php, ?lang=en, index.php, /az/…, pages of the WordPress site) are sent to the new ones
 * with a permanent redirect.
 * Runs in the global scope on purpose: the API and installer scripts are plain scripts.
 */
require_once dirname(__DIR__) . '/bootstrap.php';
require_once __DIR__ . '/helpers.php';

$reqPath = rawurldecode((string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH));
$reqBase = base_url();
if ($reqBase !== '' && $reqPath === $reqBase) redirect($reqBase . '/');
if ($reqBase !== '' && str_starts_with($reqPath, $reqBase . '/')) $reqPath = substr($reqPath, strlen($reqBase));
$reqPath = ltrim($reqPath, '/');

/* ---------- not pages ---------- */

switch ($reqPath) {
    case 'api/track':
    case 'api/track.php':
        set_lang((string) ($_GET['lang'] ?? 'az'));
        require APP_DIR . '/api/track.php';
        exit;
    case 'api/price-request':
    case 'api/price-request.php':
        set_lang((string) ($_POST['lang'] ?? 'az'));
        require APP_DIR . '/api/price-request.php';
        exit;
    case 'install':
    case 'install.php':
        require APP_DIR . '/install.php';
        exit;
    case 'sitemap.xml':
        if (!is_installed()) break;
        header('Content-Type: application/xml; charset=utf-8');
        echo view('sitemap');
        exit;
    case 'sitemap.php':
    case 'sitemap_index.xml': // sitemaps of the old WordPress site (Yoast), may still be in Search Console
    case 'page-sitemap.xml':
    case 'post-sitemap.xml':
    case 'wp-sitemap.xml':
        header('Location: ' . url('sitemap.xml'), true, 301);
        exit;
    case 'favicon.ico': // browsers and search engines ask for it at the root
        if (is_installed() && ($fav = setting('favicon')) !== '' && !preg_match('~^(https?:)?//~i', $fav)) {
            header('Location: ' . url(ltrim($fav, '/')), true, 301);
            exit;
        }
        break;
}

// pages of the old WordPress site whose address changed
if (isset(OLD_ROUTES[trim($reqPath, '/')])) {
    header('Location: ' . lurl(OLD_ROUTES[trim($reqPath, '/')], 'az'), true, 301);
    exit;
}

// picture of the old WordPress site that now lives in public/assets/img
if (str_starts_with($reqPath, 'wp-content/uploads/')) {
    require_once ROOT . '/database/seed.php';
    if ($new = OLD_IMAGES[substr($reqPath, 19)] ?? null) {
        header('Location: ' . url($new), true, 301);
        exit;
    }
}

// a folder of public/ opened without the closing slash (/admin -> /admin/)
if ($reqPath !== '' && !str_ends_with($reqPath, '/') && !str_contains($reqPath, '..') && is_file(PUBLIC_DIR . '/' . $reqPath . '/index.php')) {
    $qs = (string) ($_SERVER['QUERY_STRING'] ?? '');
    header('Location: ' . url($reqPath . '/') . ($qs !== '' ? '?' . $qs : ''), true, 301);
    exit;
}

/* ---------- pages ---------- */

// language prefix: en/…, ru/… (az/… is accepted and redirected to the address without a prefix)
$reqLang = 'az';
$reqRest = $reqPath;
if (preg_match('~^(az|en|ru)(?:/|$)~', $reqPath, $m)) {
    $reqLang = $m[1];
    $reqRest = substr($reqPath, strlen($m[0]));
} elseif (isset($_GET['lang']) && in_array($_GET['lang'], LANGS, true)) {
    $reqLang = $_GET['lang']; // old ?lang=en links
}
$reqRoute = route_of($reqRest);

if (isset(SITE_ROUTES[$reqRoute])) {
    $canonical = ($reqLang === 'az' ? '' : $reqLang . '/') . $reqRoute;
    if ($reqPath !== $canonical || isset($_GET['lang'])) {
        $q = $_GET;
        unset($q['lang']);
        header('Location: ' . lurl($reqRoute, $reqLang) . ($q ? '?' . http_build_query($q) : ''), true, 301);
        exit;
    }
    set_lang($reqLang);
    $GLOBALS['site_route'] = $reqRoute;
    site_boot();
    render_page(SITE_ROUTES[$reqRoute]);
    exit;
}

// unknown address (not cached: a file that is missing now may be uploaded a minute later)
header('Cache-Control: no-store');
set_lang($reqLang);
$GLOBALS['site_route'] = '';
site_boot();
render_page('404');
