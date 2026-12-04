<?php
/*
 * ALOMaster.com installer: creates tables, fills initial content and the first admin account.
 * Web:  open /install once. After installation it locks itself (storage/installed.lock).
 * CLI:  php app/install.php admin@example.com "StrongPassword" "Name"
 */
require_once __DIR__ . '/bootstrap.php';
require_once ROOT . '/database/seed.php';

$cli = PHP_SAPI === 'cli';

function install_checks(): array
{
    $c = [];
    $c[] = ['PHP ≥ 8.1', version_compare(PHP_VERSION, '8.1.0', '>='), PHP_VERSION];
    $drv = db_driver();
    $c[] = ["PDO $drv", extension_loaded('pdo_' . $drv), ''];
    $c[] = ['mbstring', extension_loaded('mbstring'), ''];
    $c[] = ['fileinfo', extension_loaded('fileinfo'), ''];
    foreach (['storage', 'public/uploads'] as $d) {
        if (!is_dir(ROOT . "/$d")) @mkdir(ROOT . "/$d", 0775, true);
        $c[] = ["$d/ — " . 'yazıla bilən', is_writable(ROOT . "/$d"), ''];
    }
    try {
        db();
        $c[] = ['DB bağlantısı', true, ''];
    } catch (Throwable $e) {
        $c[] = ['DB bağlantısı', false, $e->getMessage()];
    }
    return $c;
}

function run_install(string $email, string $password, string $name): array
{
    $errors = [];
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'E-mail düzgün deyil.';
    if (mb_strlen($password) < 8) $errors[] = 'Şifrə ən azı 8 simvol olmalıdır.';
    if ($errors) return $errors;

    create_schema();
    seed_all();
    if ((int) val('SELECT COUNT(*) FROM admins') === 0) {
        insert('admins', ['email' => mb_strtolower($email), 'name' => $name ?: 'Admin', 'password_hash' => password_hash($password, PASSWORD_DEFAULT), 'role' => 'admin', 'created_at' => now()]);
    }
    file_put_contents(ROOT . '/storage/installed.lock', date('c'));
    return [];
}

/* ---------- CLI ---------- */
if ($cli) {
    if (is_installed()) { fwrite(STDERR, "Artıq quraşdırılıb (storage/installed.lock).\n"); exit(1); }
    foreach (install_checks() as [$label, $ok, $info]) echo ($ok ? '[ok] ' : '[!!] ') . "$label $info\n";
    [$email, $pass, $name] = [$argv[1] ?? '', $argv[2] ?? '', $argv[3] ?? 'Admin'];
    $errors = run_install($email, $pass, $name);
    if ($errors) { fwrite(STDERR, implode("\n", $errors) . "\n"); exit(1); }
    echo "Hazırdır. Admin: $email\n";
    exit(0);
}

/* ---------- Web ---------- */
start_session();
$done = false;
$errors = [];
$checks = install_checks();
$allOk = !in_array(false, array_column($checks, 1), true);

if (!is_installed() && is_post() && $allOk) {
    if (!csrf_ok()) {
        $errors[] = 'Sessiya vaxtı bitib, yenidən cəhd edin.';
    } elseif (post('password') !== post('password2')) {
        $errors[] = 'Şifrələr eyni deyil.';
    } else {
        try {
            $errors = run_install(post('email'), post('password'), post('name'));
            $done = !$errors;
        } catch (Throwable $e) {
            $errors[] = 'Xəta: ' . $e->getMessage();
        }
    }
}
?><!DOCTYPE html>
<html lang="az">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>ALOMaster.com — Quraşdırma</title>
<link rel="stylesheet" href="<?= e(url('admin/assets/admin.css')) ?>">
</head>
<body class="auth-page">
<div class="auth-card auth-card--wide">
  <div class="auth-logo"><span class="lg-a">alo</span><span class="lg-m">master</span><span class="lg-c">.com</span></div>
  <h1>Quraşdırma</h1>
  <?php if (is_installed() && !$done): ?>
    <p class="auth-sub">Sayt artıq quraşdırılıb. Yenidən quraşdırmaq üçün <code>storage/installed.lock</code> faylını silin.</p>
    <a class="btn btn-primary btn-block" href="<?= e(url('admin/')) ?>">Admin panelə keç</a>
  <?php elseif ($done): ?>
    <div class="alert alert-success">Hazırdır! Cədvəllər yaradıldı, ilkin məzmun əlavə olundu.</div>
    <p class="auth-sub">Quraşdırma səhifəsi artıq kilidlidir (<code>storage/installed.lock</code>).</p>
    <a class="btn btn-primary btn-block" href="<?= e(url('admin/')) ?>">Admin panelə daxil ol</a>
  <?php else: ?>
    <p class="auth-sub">Cədvəllər yaradılacaq, saytın mətnləri, xidmətlər, slaydlar və əməkdaşlar əlavə olunacaq.</p>
    <ul class="checklist">
      <?php foreach ($checks as [$label, $ok, $info]): ?>
        <li class="<?= $ok ? 'ok' : 'bad' ?>"><span><?= $ok ? '✓' : '✕' ?></span> <?= e($label) ?> <?php if ($info): ?><small><?= e($info) ?></small><?php endif; ?></li>
      <?php endforeach; ?>
    </ul>
    <?php foreach ($errors as $er): ?><div class="alert alert-error"><?= e($er) ?></div><?php endforeach; ?>
    <?php if ($allOk): ?>
    <form method="post" class="form" autocomplete="off">
      <?= csrf_field() ?>
      <label class="field"><span>Admin adı</span><input name="name" value="<?= e(post('name', 'Admin')) ?>" required></label>
      <label class="field"><span>E-mail</span><input type="email" name="email" value="<?= e(post('email')) ?>" required></label>
      <label class="field"><span>Şifrə (min. 8 simvol)</span><input type="password" name="password" minlength="8" required></label>
      <label class="field"><span>Şifrə (təkrar)</span><input type="password" name="password2" minlength="8" required></label>
      <button class="btn btn-primary btn-block" type="submit">Quraşdır</button>
    </form>
    <?php else: ?>
      <div class="alert alert-error">Əvvəlcə yuxarıdakı problemləri həll edin (config/config.php, verilənlər bazası, qovluq icazələri).</div>
    <?php endif; ?>
  <?php endif; ?>
</div>
</body>
</html>
