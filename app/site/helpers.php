<?php
/*
 * Public site helpers: page list, language-aware links, data for the templates, small HTML pieces
 * and the functions that render templates from views/.
 *
 * Addresses: az has no prefix (/xidmetler), en and ru add one (/en/xidmetler, /ru/xidmetler).
 */

/* Pages: address => template in views/pages/ (also the menu key). '' is the home page. */
const SITE_ROUTES = [
    ''               => 'home',
    'haqqimizda'     => 'about',
    'xidmetler'      => 'services',
    'izleme'         => 'tracking',
    'emekdaslar'     => 'partners',
    'qiymet-sorgusu' => 'price',
    'elaqe'          => 'contact',
];

/* Main menu: page key => [address, text key]. */
const SITE_NAV = [
    'home'     => ['', 'nav.home'],
    'about'    => ['haqqimizda', 'nav.about'],
    'services' => ['xidmetler', 'nav.services'],
    'tracking' => ['izleme', 'nav.tracking2'],
    'partners' => ['emekdaslar', 'nav.partners'],
    'contact'  => ['elaqe', 'nav.contact'],
];

/* Order status colours on the site: [dot, text, background, icon]. */
const SITE_STATUS = [
    'received'  => ['#4CA9E4', '#0B6FA8', '#EAF5FC', 'i-box'],
    'repair'    => ['#2052C9', '#2052C9', '#EAF0FC', 'i-wrench'],
    'waiting'   => ['#F2A93B', '#A86300', '#FFF5E3', 'i-pause'],
    'returned'  => ['#94A3B8', '#52607A', '#F1F4F8', 'i-undo'],
    'delivered' => ['#80BE2B', '#4D7F12', '#EFF7E4', 'i-check'],
];

/* Pictures used when the setting is empty (Admin → Settings). */
const SITE_DEFAULT_IMG = [
    'about_img1' => 'assets/img/about-1.jpg',
    'about_img2' => 'assets/img/about-2.jpg',
];

/* ---------- links ---------- */

/* Address of the page being shown (without the language prefix), set by the router. */
function current_route(): string
{
    return $GLOBALS['site_route'] ?? '';
}

/* Page address from a link typed in the admin or saved before clean addresses: 'xidmetler.php' -> 'xidmetler'. */
function route_of(string $path): string
{
    $path = trim($path, '/');
    if ($path === 'index.php' || $path === 'index') return '';
    if (str_ends_with($path, '.php') && isset(SITE_ROUTES[substr($path, 0, -4)])) return substr($path, 0, -4);
    return $path;
}

/* Internal link in the current (or given) language: lurl('xidmetler#ssd') -> /en/xidmetler#ssd */
function lurl(string $path = '', ?string $lang = null): string
{
    $lang ??= current_lang();
    $tail = '';
    if (($p = strcspn($path, '?#')) < strlen($path)) {
        $tail = substr($path, $p);
        $path = substr($path, 0, $p);
    }
    return url(($lang === 'az' ? '' : $lang . '/') . route_of($path)) . $tail;
}

/* Same page in another language (keeps the other query parameters, e.g. the tracking code). */
function lang_url(string $lang): string
{
    $q = $_GET;
    unset($q['sorgu'], $q['lang']);
    return lurl(current_route(), $lang) . ($q ? '?' . http_build_query($q) : '');
}

function site_origin(): string
{
    $cfg = rtrim((string) config('site_url', ''), '/');
    if ($cfg !== '') return $cfg;
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $host = preg_replace('/[^A-Za-z0-9.:-]/', '', (string) ($_SERVER['HTTP_HOST'] ?? 'alomaster.com'));
    return ($https ? 'https' : 'http') . '://' . $host;
}

function abs_url(string $u): string
{
    return preg_match('~^https?://~i', $u) ? $u : site_origin() . $u;
}

/* File from public/ with its change time, so browsers reload it after an update. */
function asset(string $path): string
{
    return url($path) . '?v=' . (@filemtime(PUBLIC_DIR . '/' . $path) ?: '1');
}

/* Link typed in the admin (slide buttons): "whatsapp", a page name, an anchor or a full URL. */
function site_href(string $u): string
{
    $u = trim($u);
    if ($u === '') return '';
    if (strtolower($u) === 'whatsapp') return site_wa();
    if ($u[0] === '#') return $u;
    if (preg_match('~^[a-z][a-z0-9+.-]*:|^//~i', $u)) return safe_link($u);
    return lurl(ltrim($u, '/'));
}

/* Attributes for a link: external links open in a new tab, links to the price page open the price form. */
function link_attrs(string $raw): string
{
    $raw = trim($raw);
    if (strtolower($raw) === 'whatsapp' || preg_match('~^(https?:)?//~i', $raw)) return ' target="_blank" rel="noopener"';
    if (route_of(substr($raw, 0, strcspn($raw, '?#'))) === 'qiymet-sorgusu') return ' data-open-price';
    return '';
}

function site_wa(?string $text = null): string
{
    $lang = current_lang();
    return wa_link(null, $text ?? setting('wa_text_' . $lang, setting('wa_text_az')));
}

function site_tel(): string
{
    return tel_href(setting('phone'));
}

function site_img(string $key): string
{
    return media_url(setting($key, SITE_DEFAULT_IMG[$key] ?? ''));
}

function site_socials(): array
{
    $out = [];
    foreach (['instagram', 'facebook', 'tiktok', 'youtube', 'telegram', 'linkedin'] as $k) {
        if ($u = safe_link(setting($k))) $out[$k] = $u;
    }
    return $out;
}

/* ---------- data ---------- */

function site_slides(): array
{
    return rows('SELECT * FROM slides WHERE is_active = 1 ORDER BY sort, id');
}

function site_services(bool $homeOnly = false): array
{
    return rows('SELECT * FROM services WHERE is_active = 1' . ($homeOnly ? ' AND show_home = 1' : '') . ' ORDER BY sort, id');
}

function site_partners(): array
{
    return rows('SELECT * FROM partners WHERE is_active = 1 ORDER BY sort, id');
}

/* Service description: one line = one point, "Title: text". */
function service_points(string $body): array
{
    $out = [];
    foreach (preg_split('/\R/u', trim($body)) ?: [] as $line) {
        $line = preg_replace('/^[\s\-•*]+|\s+$/u', '', $line);
        if ($line === '') continue;
        $out[] = preg_match('/^(.{2,90}?):\s+(.+)$/us', $line, $m) ? [$m[1], $m[2]] : ['', $line];
    }
    return $out;
}

/* Organization data for search engines (home and contact pages). */
function org_jsonld(): array
{
    $d = [
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        'name' => setting('site_name', 'ALOMaster.com'),
        'url' => abs_url(url('')),
        'description' => t('meta.desc1'),
    ];
    if ($logo = media_url(setting('logo'))) $d['logo'] = $d['image'] = abs_url($logo);
    if ($tel = normalize_phone(setting('phone'))) $d['telephone'] = '+' . $tel;
    if ($email = setting('email')) $d['email'] = $email;
    if ($addr = setting('address_az')) $d['address'] = ['@type' => 'PostalAddress', 'streetAddress' => $addr, 'addressCountry' => 'AZ'];
    if ($s = array_values(site_socials())) $d['sameAs'] = $s;
    return $d;
}

/* ---------- small HTML pieces ---------- */

function ic(string $id, string $cls = ''): string
{
    return '<svg class="ico' . ($cls !== '' ? ' ' . e($cls) : '') . '" aria-hidden="true"><use href="#' . e($id) . '"/></svg>';
}

function svg_sprite(): string
{
    $h = '<svg width="0" height="0" style="position:absolute" aria-hidden="true">';
    foreach (SITE_ICONS + SERVICE_ICONS as $id => $paths) $h .= '<symbol id="' . e($id) . '" viewBox="0 0 24 24">' . $paths . '</symbol>';
    return $h . '</svg>';
}

function lang_switch(): string
{
    $cur = current_lang();
    $h = '<div class="lang" role="group" aria-label="' . e(t('nav.lang')) . '">';
    foreach (LANGS as $l) {
        $h .= '<a href="' . e(lang_url($l)) . '" hreflang="' . $l . '" lang="' . $l . '"' . ($l === $cur ? ' aria-current="true"' : '') . '>' . strtoupper($l) . '</a>';
    }
    return $h . '</div>';
}

function status_style(string $status): string
{
    [$dot, $txt, $bg] = SITE_STATUS[$status] ?? SITE_STATUS['received'];
    return "--c:$dot;--ct:$txt;--cb:$bg";
}

function site_logo(): string
{
    $name = setting('site_name', 'ALOMaster.com');
    if ($logo = media_url(setting('logo'))) {
        return '<img src="' . e($logo) . '" alt="' . e($name) . '" width="141" height="44">';
    }
    return '<span class="flogo"><span class="a">alo</span><span class="m">master</span><span class="c">.com</span></span>';
}

/* Multi-line text from the admin -> paragraphs or a list. */
function text_block(string $s): string
{
    $lines = array_values(array_filter(array_map('trim', preg_split('/\R/u', trim($s)) ?: []), 'strlen'));
    if (count($lines) > 1) {
        return '<ul class="tlist">' . implode('', array_map(fn($l) => '<li>' . e(preg_replace('/^[\-•*]\s*/u', '', $l)) . '</li>', $lines)) . '</ul>';
    }
    return '<p>' . e($lines[0] ?? '') . '</p>';
}

/* ---------- templates ---------- */

/* Renders views/<name>.php with the given variables and returns the HTML. */
function view(string $__name, array $__vars = []): string
{
    extract($__vars, EXTR_SKIP);
    ob_start();
    try {
        require VIEWS_DIR . '/' . $__name . '.php';
    } catch (Throwable $__err) {
        ob_end_clean();
        throw $__err;
    }
    return (string) ob_get_clean();
}

/* A piece shared by several pages: views/blocks/<name>.php */
function block(string $name, array $vars = []): string
{
    return view('blocks/' . $name, $vars);
}

/*
 * Outputs a whole page. views/pages/<name>.php is rendered first: it fills $page (title, desc, image, preload,
 * noindex, jsonld) and may set the HTTP status. Then views/layout.php wraps it in the header and footer.
 */
function render_page(string $name): void
{
    $page = ['key' => $name, 'path' => current_route()];
    $content = (static function (string $__file) use (&$page): string {
        ob_start();
        try {
            require $__file;
        } catch (Throwable $__err) {
            ob_end_clean();
            throw $__err;
        }
        return (string) ob_get_clean();
    })(VIEWS_DIR . "/pages/$name.php");
    echo view('layout', ['page' => $page, 'content' => $content]);
}

/* Checks and headers before a public page is sent. */
function site_boot(): void
{
    if (is_installed() && setting('img_migrated') !== '1') {
        require_once ROOT . '/database/seed.php';
        migrate_old_images(); // first visit after the update: pictures from the old WordPress folder -> public/assets/img
    }
    if (!is_installed()) {
        http_response_code(503);
        header('Content-Type: text/html; charset=utf-8');
        exit('<!DOCTYPE html><meta charset="utf-8"><title>ALOMaster.com</title><p style="font:16px system-ui;padding:40px">Sayt hələ quraşdırılmayıb: <a href="' . e(url('install')) . '">install</a></p>');
    }
    header('Content-Type: text/html; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}
