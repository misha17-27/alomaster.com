<?php
/* Admin helpers: layout, icons, form fields, small UI pieces. */

/* Languages a customer can get the order letters in (names as the customer reads them, order of the site switcher). */
const MAIL_LANGS = ['az' => 'Azərbaycanca', 'ru' => 'Русский', 'en' => 'English'];

function aurl(string $section, array $params = []): string
{
    return 'index.php?' . http_build_query(['section' => $section] + $params);
}

function back_to(string $section, array $params = []): never
{
    redirect(aurl($section, $params));
}

const ICONS = [
    'dashboard' => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
    'orders'    => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
    'customers' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
    'requests'  => '<path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>',
    'slides'    => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.09-3.09a2 2 0 0 0-2.82 0L6 21"/>',
    'services'  => '<path d="m12 2 9 5-9 5-9-5 9-5z"/><path d="m3 12 9 5 9-5"/><path d="m3 17 9 5 9-5"/>',
    'partners'  => '<path d="M11 17a4 4 0 0 1-8 0V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2Z"/><path d="M16.7 13H19a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2H7"/><path d="M7 17h.01"/><path d="m11 8 2.3-2.3a2.4 2.4 0 0 1 3.4.01L18.4 7.4a2.4 2.4 0 0 1 .01 3.4L11 18.2"/>',
    'texts'     => '<path d="M4 7V4h16v3"/><path d="M9 20h6"/><path d="M12 4v16"/>',
    'pages'     => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/>',
    'media'     => '<rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.09-3.09a2 2 0 0 0-2.82 0L6 21"/>',
    'mail'      => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
    'security'  => '<rect width="18" height="11" x="3" y="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
    'settings'  => '<path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/>',
    'admins'    => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
    'profile'   => '<circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 0 0-16 0"/>',
    'logout'    => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/>',
    'external'  => '<path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
    'plus'      => '<path d="M12 5v14M5 12h14"/>',
    'edit'      => '<path d="M12 20h9"/><path d="M16.38 3.62a1 1 0 0 1 3 3L7.37 18.64a2 2 0 0 1-.86.5l-2.87.84a.5.5 0 0 1-.62-.62l.84-2.87a2 2 0 0 1 .5-.86z"/>',
    'trash'     => '<path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>',
    'restore'   => '<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/>',
    'search'    => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
    'eye'       => '<path d="M2.06 12.35a1 1 0 0 1 0-.7 10.75 10.75 0 0 1 19.88 0 1 1 0 0 1 0 .7 10.75 10.75 0 0 1-19.88 0"/><circle cx="12" cy="12" r="3"/>',
    'print'     => '<path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 9V3a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/><rect x="6" y="14" width="12" height="8" rx="1"/>',
    'phone'     => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
    'menu'      => '<path d="M4 6h16M4 12h16M4 18h16"/>',
    'x'         => '<path d="M18 6 6 18M6 6l12 12"/>',
    'check'     => '<path d="M20 6 9 17l-5-5"/>',
    'back'      => '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>',
    'grip'      => '<circle cx="9" cy="6" r="1"/><circle cx="15" cy="6" r="1"/><circle cx="9" cy="12" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="9" cy="18" r="1"/><circle cx="15" cy="18" r="1"/>',
    'copy'      => '<rect x="8" y="8" width="14" height="14" rx="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>',
    'clock'     => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
    'upload'    => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m17 8-5-5-5 5"/><path d="M12 3v12"/>',
    'globe'     => '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>',
    'wa'        => '<path fill="currentColor" stroke="none" d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.08-.3-.15-1.26-.47-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.14.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.07c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.7.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2-1.41.25-.7.25-1.29.18-1.41-.08-.13-.28-.2-.57-.35m-5.42 7.4h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.89-9.88 2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.89 6.99c0 5.45-4.44 9.88-9.88 9.88m8.41-18.3A11.82 11.82 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.89c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.88 11.88 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.89a11.82 11.82 0 0 0-3.48-8.41Z"/>',
];

function icon(string $name, string $cls = ''): string
{
    $p = ICONS[$name] ?? SERVICE_ICONS[$name] ?? '';
    return '<svg class="ico ' . e($cls) . '" viewBox="0 0 24 24" aria-hidden="true">' . $p . '</svg>';
}

function nav_items(): array
{
    $newReq = (int) val("SELECT COUNT(*) FROM price_requests WHERE status = 'new'");
    $active = (int) val("SELECT COUNT(*) FROM orders WHERE status IN ('received','repair','waiting') AND deleted_at IS NULL");
    return [
        __('Главное') => [
            'dashboard' => [__('Панель'), 0],
        ],
        __('Сервис') => [
            'orders'    => [__('Заказы (трекинг)'), $active],
            'customers' => [__('Клиенты'), 0],
            'requests'  => [__('Запросы цены'), $newReq],
        ],
        __('Контент сайта') => [
            'pages'    => [__('Страницы'), 0],
            'media'    => [__('Изображения'), 0],
            'slides'   => [__('Слайдер'), 0],
            'services' => [__('Услуги'), 0],
            'partners' => [__('Партнёры'), 0],
            'texts'    => [__('Тексты сайта'), 0],
            'settings' => [__('Настройки'), 0],
        ],
        __('Система') => [
            'mail'     => [__('Почта (SMTP)'), 0],
            'security' => [__('Безопасность'), 0],
            'admins'   => [__('Пользователи'), 0],
            'profile'  => [__('Мой профиль'), 0],
        ],
    ];
}

function admin_header(string $title, string $actions = '', string $subtitle = ''): void
{
    global $section;
    $admin = current_admin();
    $flashes = take_flashes();
    $alang = admin_lang();
    ?><!DOCTYPE html>
<html lang="<?= $alang ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="csrf" content="<?= e(csrf_token()) ?>">
<title><?= e($title) ?> — <?= e(setting('site_name', 'ALOMaster.com')) ?> admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Onest:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/admin.css?v=<?= @filemtime(PUBLIC_DIR . '/admin/assets/admin.css') ?>">
<?php if ($fav = setting('favicon')): ?><link rel="icon" href="<?= e(media_url($fav)) ?>"><?php endif; ?>
</head>
<body class="admin">
<aside class="sidebar" id="sidebar">
  <a class="sb-brand" href="index.php">
    <span class="sb-logo"><span class="lg-a">alo</span><span class="lg-m">master</span><span class="lg-c">.com</span></span>
    <span class="sb-tag"><?= e(__('Админ-панель')) ?></span>
  </a>
  <nav class="sb-nav">
    <?php foreach (nav_items() as $group => $items): $items = array_filter($items, 'can_open', ARRAY_FILTER_USE_KEY); if (!$items) continue; ?>
      <div class="sb-group"><?= e($group) ?></div>
      <?php foreach ($items as $key => [$label, $count]): ?>
        <a class="sb-link<?= $section === $key ? ' is-active' : '' ?>" href="<?= e(aurl($key)) ?>">
          <?= icon($key) ?><span><?= e($label) ?></span><?php if ($count): ?><b class="sb-count"><?= $count ?></b><?php endif; ?>
        </a>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </nav>
  <div class="sb-foot">
    <a class="sb-link" href="<?= e(url('')) ?>" target="_blank" rel="noopener"><?= icon('external') ?><span><?= e(__('Открыть сайт')) ?></span></a>
    <form method="post" action="index.php?section=logout"><?= csrf_field() ?>
      <button class="sb-link" type="submit"><?= icon('logout') ?><span><?= e(__('Выйти')) ?></span></button>
    </form>
  </div>
</aside>
<div class="sb-overlay" data-close-sidebar></div>
<div class="main">
  <header class="topbar">
    <button class="icon-btn burger" type="button" data-open-sidebar aria-label="Menu"><?= icon('menu') ?></button>
    <?php if (can_open('orders')): ?>
    <form class="top-search" action="index.php" method="get">
      <input type="hidden" name="section" value="orders">
      <?= icon('search') ?>
      <input type="search" name="q" placeholder="<?= e(__('Код, клиент, телефон, устройство…')) ?>" value="<?= $section === 'orders' ? e($_GET['q'] ?? '') : '' ?>">
    </form>
    <?php endif; ?>
    <div class="top-right">
      <div class="seg seg-lang" role="group" aria-label="<?= e(__('Язык админ-панели')) ?>">
        <?= icon('globe') ?>
        <?php foreach (ADMIN_LANGS as $l): ?>
          <a href="<?= e(qs(['alang' => $l])) ?>" class="<?= $alang === $l ? 'on' : '' ?>" lang="<?= $l ?>"><?= strtoupper($l) ?></a>
        <?php endforeach; ?>
      </div>
      <a class="btn btn-ghost top-btn" href="<?= e(url('')) ?>" target="_blank" rel="noopener" title="<?= e(__('Открыть сайт в новой вкладке')) ?>"><?= icon('external') ?><span><?= e(__('Сайт')) ?></span></a>
      <form method="post" action="index.php?section=logout" class="inline"><?= csrf_field() ?>
        <button class="btn btn-exit top-btn" type="submit" title="<?= e(__('Выйти')) ?>"><?= icon('logout') ?><span><?= e(__('Выйти')) ?></span></button>
      </form>
      <a class="top-user" href="<?= e(aurl('profile')) ?>" title="<?= e(__('Мой профиль')) ?>">
        <span class="avatar"><?= e(mb_strtoupper(mb_substr($admin['name'] ?: $admin['email'], 0, 1))) ?></span>
        <span class="top-user-name"><?= e($admin['name'] ?: $admin['email']) ?></span>
      </a>
    </div>
  </header>
  <main class="content">
    <div class="page-head">
      <div>
        <h1><?= e($title) ?></h1>
        <?php if ($subtitle): ?><p class="page-sub"><?= $subtitle ?></p><?php endif; ?>
      </div>
      <?php if ($actions): ?><div class="page-actions"><?= $actions ?></div><?php endif; ?>
    </div>
    <?php foreach ($flashes as [$type, $msg]): ?>
      <div class="alert alert-<?= e($type) ?>" data-autohide><?= icon($type === 'success' ? 'check' : 'x') ?><span><?= e($msg) ?></span></div>
    <?php endforeach; ?>
<?php
}

function admin_footer(): void
{
    ?>
  </main>
</div>
<div class="toast" id="toast" role="status" aria-live="polite"></div>
<script src="assets/admin.js?v=<?= @filemtime(PUBLIC_DIR . '/admin/assets/admin.js') ?>"></script>
</body>
</html>
<?php
}

/* ---------- UI pieces ---------- */

function status_badge(?string $status, ?string $lang = null): string
{
    $st = order_statuses()[$status ?? ''] ?? null;
    if (!$st) return '<span class="badge">' . e($status) . '</span>';
    $lang ??= admin_lang();
    return '<span class="badge badge-' . $st['color'] . '"><i></i>' . e($st[$lang] ?? $st['az']) . '</span>';
}

function request_statuses(): array
{
    return ['new' => [__('Новый'), 'sky'], 'progress' => [__('В работе'), 'amber'], 'done' => [__('Обработан'), 'green']];
}

function request_badge(?string $s): string
{
    [$label, $color] = request_statuses()[$s ?? ''] ?? [(string) $s, 'gray'];
    return '<span class="badge badge-' . $color . '"><i></i>' . e($label) . '</span>';
}

function btn(string $href, string $label, string $icon = '', string $cls = 'btn-ghost', string $extra = ''): string
{
    return '<a class="btn ' . $cls . '" href="' . e($href) . '" ' . $extra . '>' . ($icon ? icon($icon) : '') . '<span>' . e($label) . '</span></a>';
}

/* POST button (delete, toggle…) with optional confirmation text. */
function post_btn(string $action, string $label, string $icon, string $cls = 'btn-ghost', string $confirm = '', array $hidden = []): string
{
    $h = csrf_field();
    foreach ($hidden as $k => $v) $h .= '<input type="hidden" name="' . e($k) . '" value="' . e($v) . '">';
    return '<form method="post" action="' . e($action) . '" class="inline"' . ($confirm ? ' data-confirm="' . e($confirm) . '"' : '') . '>' . $h
        . '<button type="submit" class="btn ' . $cls . '" title="' . e($label) . '">' . icon($icon) . '<span>' . e($label) . '</span></button></form>';
}

function pagination(array $p): string
{
    if ($p['pages'] <= 1) return '';
    $out = '<nav class="pager">';
    $from = max(1, $p['page'] - 2);
    $to = min($p['pages'], $p['page'] + 2);
    if ($p['page'] > 1) $out .= '<a href="' . e(qs(['page' => $p['page'] - 1])) . '">‹</a>';
    if ($from > 1) $out .= '<a href="' . e(qs(['page' => 1])) . '">1</a>' . ($from > 2 ? '<span>…</span>' : '');
    for ($i = $from; $i <= $to; $i++) {
        $out .= $i === $p['page'] ? '<b>' . $i . '</b>' : '<a href="' . e(qs(['page' => $i])) . '">' . $i . '</a>';
    }
    if ($to < $p['pages']) $out .= ($to < $p['pages'] - 1 ? '<span>…</span>' : '') . '<a href="' . e(qs(['page' => $p['pages']])) . '">' . $p['pages'] . '</a>';
    if ($p['page'] < $p['pages']) $out .= '<a href="' . e(qs(['page' => $p['page'] + 1])) . '">›</a>';
    return $out . '</nav>';
}

function empty_state(string $text, string $action = ''): string
{
    return '<div class="empty">' . icon('search') . '<p>' . e($text) . '</p>' . $action . '</div>';
}

/* ---------- form fields ---------- */

function attrs(array $a): string
{
    $out = '';
    foreach ($a as $k => $v) {
        if ($v === false || $v === null) continue;
        $out .= $v === true ? ' ' . e($k) : ' ' . e($k) . '="' . e($v) . '"';
    }
    return $out;
}

function field_text(string $name, string $label, $value = '', array $a = [], string $hint = ''): string
{
    $type = $a['type'] ?? 'text';
    unset($a['type']);
    return '<label class="field"><span>' . e($label) . '</span><input type="' . e($type) . '" name="' . e($name) . '" value="' . e($value) . '"' . attrs($a) . '>'
        . ($hint ? '<small>' . $hint . '</small>' : '') . '</label>';
}

function field_textarea(string $name, string $label, $value = '', array $a = [], string $hint = ''): string
{
    $a += ['rows' => 4];
    return '<label class="field"><span>' . e($label) . '</span><textarea name="' . e($name) . '"' . attrs($a) . '>' . e($value) . '</textarea>'
        . ($hint ? '<small>' . $hint . '</small>' : '') . '</label>';
}

function field_select(string $name, string $label, array $options, $value = '', array $a = []): string
{
    $o = '';
    foreach ($options as $k => $v) $o .= '<option value="' . e($k) . '"' . ((string) $k === (string) $value ? ' selected' : '') . '>' . e($v) . '</option>';
    return '<label class="field"><span>' . e($label) . '</span><select name="' . e($name) . '"' . attrs($a) . '>' . $o . '</select></label>';
}

function field_check(string $name, string $label, $checked, string $hint = ''): string
{
    return '<label class="check"><input type="hidden" name="' . e($name) . '" value="0"><input type="checkbox" name="' . e($name) . '" value="1"' . ($checked ? ' checked' : '') . '>'
        . '<span class="switch"></span><span>' . e($label) . ($hint ? '<small>' . e($hint) . '</small>' : '') . '</span></label>';
}

/* Image upload with preview of the current file and a "remove" checkbox. */
function field_image(string $name, string $label, ?string $current, string $hint = ''): string
{
    $prev = $current ? '<img src="' . e(media_url($current)) . '" alt="">' : '<span class="img-ph">' . icon('slides') . '</span>';
    $remove = $current ? '<label class="check check-sm"><input type="checkbox" name="' . e($name) . '_remove" value="1"><span>' . e(__('Удалить')) . '</span></label>' : '';
    return '<div class="field field-image"><span>' . e($label) . '</span><div class="img-box"><div class="img-prev" data-preview>' . $prev . '</div>'
        . '<div class="img-ctl"><label class="btn btn-ghost btn-sm file-btn">' . icon('upload') . '<span>' . e(__('Выбрать файл')) . '</span>'
        . '<input type="file" name="' . e($name) . '" accept="image/jpeg,image/png,image/webp,image/gif,image/x-icon" data-image-input></label>'
        . $remove . '<small>' . ($hint ?: e(__('JPG, PNG, WEBP или GIF, до 8 МБ.'))) . '</small></div></div></div>';
}

/* Language tab bar for multilingual forms; panes are elements with data-lang="az|en|ru". */
function lang_tabs(): string
{
    $out = '<div class="lang-tabs" role="tablist">';
    foreach (LANGS as $i => $l) {
        $out .= '<button type="button" role="tab" data-lang-tab="' . $l . '" class="' . ($i === 0 ? 'on' : '') . '"><span class="flag flag-' . $l . '"></span>' . strtoupper($l) . '</button>';
    }
    return $out . '</div>';
}

/* Multilingual field: three inputs (name_az / name_en / name_ru), only the active language is visible. */
function field_ml(string $name, string $label, array $row, string $type = 'text', array $a = [], string $hint = ''): string
{
    $out = '';
    foreach (LANGS as $i => $l) {
        $fa = $a;
        if ($l !== 'az') unset($fa['required']);
        $lbl = $label . ' · ' . strtoupper($l);
        $v = $row["{$name}_{$l}"] ?? '';
        $html = $type === 'textarea' ? field_textarea("{$name}_{$l}", $lbl, $v, $fa, $hint) : field_text("{$name}_{$l}", $lbl, $v, $fa, $hint);
        $out .= '<div class="ml-pane" data-lang="' . $l . '"' . ($i ? ' hidden' : '') . '>' . $html . '</div>';
    }
    return $out;
}

/* Reads posted multilingual values into [name_az => …, name_en => …, name_ru => …]. */
function post_ml(string $name, int $max = 20000): array
{
    $out = [];
    foreach (LANGS as $l) $out["{$name}_{$l}"] = str_cut(post("{$name}_{$l}"), $max);
    return $out;
}

/* Handles an image field on save: returns the new stored path (or the old one). */
function handle_image(string $field, string $folder, ?string $old): ?string
{
    $new = upload_image($field, $folder);
    if ($new) {
        delete_upload($old);
        return $new;
    }
    if (!empty($_POST[$field . '_remove'])) {
        delete_upload($old);
        return '';
    }
    return $old;
}

function slugify(string $s): string
{
    $map = ['ə' => 'e', 'Ə' => 'e', 'ı' => 'i', 'İ' => 'i', 'ö' => 'o', 'Ö' => 'o', 'ü' => 'u', 'Ü' => 'u', 'ğ' => 'g', 'Ğ' => 'g', 'ş' => 's', 'Ş' => 's', 'ç' => 'c', 'Ç' => 'c'];
    $s = strtr($s, $map);
    if (function_exists('transliterator_transliterate')) $s = transliterator_transliterate('Any-Latin; Latin-ASCII', $s);
    $s = strtolower(preg_replace('/[^A-Za-z0-9]+/', '-', $s));
    return trim($s, '-') ?: 'item';
}
