<?php
/* Admin panel front controller: index.php?section=<name>&action=<name>&id=<n> */
require dirname(__DIR__) . '/app/bootstrap.php';
require __DIR__ . '/lib.php';

start_session('alm_admin');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('Cache-Control: no-store');

if (!is_installed()) redirect(url('install.php'));

// admin UI language switch
if (isset($_GET['alang']) && in_array($_GET['alang'], ['ru', 'az'], true)) {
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
    flash('error', __('Сессия устарела. Повторите действие.'));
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

$sections = ['dashboard', 'orders', 'customers', 'requests', 'slides', 'services', 'partners', 'texts', 'settings', 'admins', 'profile'];
if (!in_array($section, $sections, true)) {
    http_response_code(404);
    $section = 'dashboard';
}
require __DIR__ . "/sections/$section.php";
