<?php
/* Login page (styled after the caucasuscl.com admin: gradient background, white card). */
if (current_admin()) redirect('index.php');

$error = '';
$email = '';
[$siteKey] = turnstile_keys();

if (is_post()) {
    $email = post('email');
    if (login_blocked()) {
        $error = __('Слишком много неудачных попыток. Попробуйте через :m минут.', ['m' => LOGIN_WINDOW_MIN]);
    } elseif (!verify_turnstile(post('cf-turnstile-response'))) {
        $error = __('Подтвердите, что вы не робот.');
    } elseif (attempt_login($email, (string) ($_POST['password'] ?? ''))) {
        $next = (string) ($_GET['next'] ?? '');
        // only local admin URLs
        $ok = $next !== '' && preg_match('~^' . preg_quote(base_url() . '/admin/', '~') . 'index\.php\?[^\\\\]*$~', $next);
        redirect($ok ? $next : 'index.php');
    } else {
        $error = __('Неверный логин или пароль.');
    }
}
$alang = admin_lang();
?><!DOCTYPE html>
<html lang="<?= $alang ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e(__('Вход в панель')) ?> — <?= e(setting('site_name', 'ALOMaster.com')) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Onest:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/admin.css?v=<?= @filemtime(PUBLIC_DIR . '/admin/assets/admin.css') ?>">
<?php if ($siteKey): ?><script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script><?php endif; ?>
</head>
<body class="auth-page">
<div class="auth-card">
  <div class="auth-lang seg">
    <?php foreach (ADMIN_LANGS as $l): ?>
      <a href="?section=login&alang=<?= $l ?>" class="<?= $alang === $l ? 'on' : '' ?>" lang="<?= $l ?>"><?= strtoupper($l) ?></a>
    <?php endforeach; ?>
  </div>
  <div class="auth-logo">
    <?php if ($logo = setting('logo')): ?><img src="<?= e(media_url($logo)) ?>" alt="<?= e(setting('site_name', 'ALOMaster.com')) ?>">
    <?php else: ?><span class="lg-a">alo</span><span class="lg-m">master</span><span class="lg-c">.com</span><?php endif; ?>
  </div>
  <h1><?= e(__('Вход в панель')) ?></h1>
  <p class="auth-sub"><?= e(__('Управление контентом сайта')) ?></p>
  <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="form" novalidate>
    <?= csrf_field() ?>
    <label class="field"><span><?= e(__('Логин или e-mail')) ?></span><input type="text" name="email" value="<?= e($email) ?>" autocomplete="username" autocapitalize="none" spellcheck="false" required autofocus></label>
    <label class="field"><span><?= e(__('Пароль')) ?></span>
      <span class="pass-wrap"><input type="password" name="password" autocomplete="current-password" required>
      <button type="button" class="pass-eye" data-toggle-pass aria-label="<?= e(__('Показать пароль')) ?>"><svg class="ico" viewBox="0 0 24 24"><?= ICONS['eye'] ?></svg></button></span>
    </label>
    <?php if ($siteKey): ?><div class="cf-turnstile" data-sitekey="<?= e($siteKey) ?>" data-theme="light"></div><?php endif; ?>
    <button class="btn btn-primary btn-block btn-lg" type="submit"><?= e(__('Войти')) ?></button>
  </form>
  <a class="auth-back" href="<?= e(url('')) ?>">← <?= e(__('Вернуться на сайт')) ?></a>
</div>
<script src="assets/admin.js?v=<?= @filemtime(PUBLIC_DIR . '/admin/assets/admin.js') ?>"></script>
</body>
</html>
