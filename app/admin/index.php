<?php
/* Admin panel front controller (opened through public/admin/index.php): index.php?section=<name>&action=<name>&id=<n> */
require_once dirname(__DIR__) . '/bootstrap.php';
require __DIR__ . '/lib.php';

start_session('alm_admin');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('Cache-Control: no-store');

if (!is_installed()) redirect(url('install'));

// admin UI language switch
if (isset($_GET['alang']) && in_array($_GET['alang'], ADMIN_LANGS, true)) {
    $_SESSION['alang'] = $_GET['alang'];
    setcookie('alm_alang', $_GET['alang'], ['expires' => time() + 31536000, 'path' => (base_url() ?: '') . '/', 'samesite' => 'Lax']);
    $back = $_GET;
    unset($back['alang']);
    redirect('index.php' . ($back ? '?' . http_build_query($back) : ''));
}

$section = preg_replace('/[^a-z_]/', '', (string) ($_GET['section'] ?? 'dashboard')) ?: 'dashboard';
$action = preg_replace('/[^a-z_]/', '', (string) ($_GET['action'] ?? ''));
$id = (int) ($_GET['id'] ?? 0);

if (is_post() && !csrf_ok()) {
    // a form larger than post_max_size reaches PHP empty: that is too big a file, not an old session
    $tooBig = !$_POST && !$_FILES && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0;
    flash('error', $tooBig ? __('Файлы слишком большие для сервера: загрузите меньше фото за раз.') : __('Сессия устарела. Повторите действие.'));
    redirect($_SERVER['REQUEST_URI'] ?? 'index.php');
}

if ($section === 'login') {
    require __DIR__ . '/sections/login.php';
    exit;
}
if ($section === 'logout') {
    if (is_post()) logout();
    redirect('index.php?section=login');
}

if (!current_admin()) {
    $next = $_SERVER['REQUEST_URI'] ?? '';
    redirect('index.php?section=login' . ($next && $section !== 'dashboard' ? '&next=' . rawurlencode($next) : ''));
}

// tables, columns, texts and settings added by newer code versions appear in the admin without reinstalling
$seedVer = @filemtime(ROOT . '/database/seed.php') . '-' . @filemtime(ROOT . '/database/seed/texts.json') . '-' . @filemtime(ROOT . '/database/schema.php');
if (($_SESSION['seed_ver'] ?? '') !== $seedVer) {
    require_once ROOT . '/database/seed.php';
    seed_missing_keys();
    $_SESSION['seed_ver'] = $seedVer;
}

$sections = ['dashboard', 'orders', 'customers', 'requests', 'pages', 'media', 'slides', 'services', 'partners', 'texts', 'settings', 'mail', 'security', 'admins', 'profile'];
if (!in_array($section, $sections, true)) {
    http_response_code(404);
    $section = home_section();
}
// each role opens only its sections (Users → roles)
if (!can_open($section)) {
    if ($section !== 'dashboard') flash('error', __('У вас нет доступа к этому разделу.'));
    back_to(home_section());
}
require __DIR__ . "/sections/$section.php";
