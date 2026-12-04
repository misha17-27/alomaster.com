<?php
/*
 * Security: Cloudflare Turnstile keys (captcha on the price form and on the admin login),
 * what is protected already, last login attempts.
 * New keys are saved only after the widget has worked with them once, so wrong keys cannot lock the admin out.
 */

$fromConfig = trim(setting('turnstile_site')) === '' && trim((string) config('turnstile.site_key', '')) !== '';
[$siteNow, $secretNow] = turnstile_keys();
$pending = $_SESSION['ts_pending'] ?? null;

if (is_post() && $action === 'save') {
    $site = trim(post('ts_site'));
    $secret = trim((string) ($_POST['ts_secret'] ?? ''));
    if ($site === '') {
        setting_set('turnstile_site', '');
        setting_set('turnstile_secret', '');
        unset($_SESSION['ts_pending']);
        flash('success', $fromConfig ? __('Ключи из админки удалены. Остались ключи из config/config.php.') : __('Капча выключена.'));
        back_to('security');
    }
    if ($secret === '') $secret = $secretNow;
    if (!preg_match('/^[0-9A-Za-z_-]{10,100}$/', $site) || !preg_match('/^[0-9A-Za-z_-]{10,200}$/', $secret)) {
        flash('error', __('Ключи не похожи на ключи Turnstile: скопируйте Site Key и Secret Key из Cloudflare целиком.'));
        back_to('security');
    }
    $_SESSION['ts_pending'] = [$site, $secret];
    back_to('security', ['check' => 1]);
}

if (is_post() && $action === 'confirm' && $pending) {
    [$site, $secret] = $pending;
    $res = turnstile_check($secret, post('cf-turnstile-response'));
    if ($res['ok']) {
        setting_set('turnstile_site', $site);
        setting_set('turnstile_secret', $secret);
        unset($_SESSION['ts_pending']);
        flash('success', __('Ключи проверены и сохранены. Капча включена на форме запроса цены и при входе в панель.'));
        back_to('security');
    }
    $why = in_array('invalid-input-secret', $res['codes'], true) ? __('Secret Key неверный.')
        : (in_array('no-answer', $res['codes'], true) ? __('Сервер не смог связаться с Cloudflare.') : __('Проверка не пройдена (:c).', ['c' => implode(', ', $res['codes']) ?: '—']));
    flash('error', __('Ключи не сохранены. :why', ['why' => $why]));
    back_to('security', ['check' => 1]);
}

if (is_post() && $action === 'cancel') {
    unset($_SESSION['ts_pending']);
    back_to('security');
}

$checking = $pending && isset($_GET['check']);
$on = $siteNow !== '';
$attempts = rows('SELECT email, ip, success, created_at FROM login_attempts ORDER BY id DESC LIMIT 12');
$host = (string) parse_url(config('site_url', '') ?: 'https://alomaster.com', PHP_URL_HOST);

admin_header(__('Безопасность'), '', e(__('Капча Cloudflare Turnstile и защита сайта от ботов и подбора пароля.')));
?>
<div class="stack card-mid">
  <?php if ($checking): ?>
    <section class="card">
      <div class="card-head"><h2><?= e(__('Проверка новых ключей')) ?></h2></div>
      <p class="hint"><?= e(__('Отметьте проверку ниже и нажмите «Подтвердить». Ключи сохранятся, только если Cloudflare их примет: так неверный ключ не закроет вам вход в панель.')) ?></p>
      <form method="post" action="<?= e(aurl('security', ['action' => 'confirm'])) ?>" class="form">
        <?= csrf_field() ?>
        <div class="cf-turnstile" data-sitekey="<?= e($pending[0]) ?>" data-theme="light"></div>
        <div class="form-bar" style="margin-top:14px">
          <button class="btn btn-primary" type="submit"><?= icon('check') ?><span><?= e(__('Подтвердить')) ?></span></button>
          <button class="btn btn-ghost" type="submit" formaction="<?= e(aurl('security', ['action' => 'cancel'])) ?>"><?= e(__('Отмена')) ?></button>
        </div>
      </form>
      <p class="hint" style="margin:14px 0 0"><?= e(__('Если вместо проверки видна ошибка, Site Key неверный или в Cloudflare не указан домен :host.', ['host' => $host])) ?></p>
    </section>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
  <?php endif; ?>

  <form method="post" action="<?= e(aurl('security', ['action' => 'save'])) ?>" class="card form" autocomplete="off">
    <?= csrf_field() ?>
    <div class="card-head">
      <h2>Cloudflare Turnstile (<?= e(__('капча')) ?>) <span class="state <?= $on ? 'state-on' : 'state-off' ?>"><?= e($on ? __('включена') : __('выключена')) ?></span></h2>
    </div>
    <p class="hint"><?= e(__('Защищает от ботов форму запроса цены на сайте и вход в эту панель. Обычные посетители почти никогда ничего не нажимают: проверка проходит сама.')) ?></p>
    <?= field_text('ts_site', __('Site Key (публичный)'), $fromConfig ? '' : trim(setting('turnstile_site')), ['placeholder' => $fromConfig ? $siteNow : '0x4AAAAAAA…', 'spellcheck' => 'false'], $fromConfig ? e(__('Сейчас ключи берутся из файла config/config.php.')) : '') ?>
    <div class="field"><label for="ts-secret"><span><?= e(__('Secret Key (секретный)')) ?></span></label>
      <input type="password" id="ts-secret" name="ts_secret" value="" autocomplete="new-password" spellcheck="false" placeholder="<?= e($secretNow !== '' ? __('сохранён — оставьте пустым, чтобы не менять') : '0x4AAAAAAA…') ?>">
    </div>
    <p class="hint"><?= e(__('После «Сохранить» появится проверка с новыми ключами. Чтобы выключить капчу — очистите поле Site Key и сохраните.')) ?></p>
    <div class="form-bar">
      <button class="btn btn-primary" type="submit"><?= icon('check') ?><span><?= e(__('Сохранить')) ?></span></button>
    </div>
  </form>

  <section class="card">
    <div class="card-head"><h2><?= e(__('Где взять ключи')) ?></h2></div>
    <ol class="steps">
      <li><?= __('Зайдите на <b>dash.cloudflare.com</b> → раздел <b>Turnstile</b>.') ?></li>
      <li><?= __('Нажмите <b>Add widget</b>.') ?></li>
      <li><?= __('Domain — укажите <b>:host</b>.', ['host' => e(preg_replace('/^www\./', '', $host))]) ?></li>
      <li><?= __('Widget Mode — <b>Managed</b>.') ?></li>
      <li><?= __('Скопируйте Site Key и Secret Key в поля выше.') ?></li>
    </ol>
  </section>

  <section class="card">
    <div class="card-head"><h2><?= e(__('Что уже защищено')) ?></h2></div>
    <ul class="safe-list">
      <?php
      $items = [
          [true, __('Вход в панель'), __(':n неудачных попыток за :m минут с одного IP — дальше вход на время закрыт.', ['n' => LOGIN_MAX_FAILS, 'm' => LOGIN_WINDOW_MIN]) . ($on ? ' ' . __('Плюс капча.') : '')],
          [true, __('Форма запроса цены'), __('Скрытое поле-ловушка для ботов и не больше 5 заявок за 10 минут с одного IP.') . ($on ? ' ' . __('Плюс капча.') : '')],
          [true, __('Отслеживание заказа'), __('Не больше 30 запросов за 10 минут с одного IP; имя и телефон клиента показываются частично.')],
          [true, __('Формы админ-панели'), __('Защита от подделки запросов (CSRF); сессия — в cookie, недоступной скриптам.')],
          [true, __('Файлы сайта'), __('Код, настройки и база закрыты для браузера; в папке загрузок PHP не выполняется.')],
          [true, __('Пароли'), __('Хранятся только в виде хеша, их нельзя прочитать даже из базы.')],
          [true, 'Cloudflare', __('Настоящий IP посетителя берётся из заголовка Cloudflare, только если запрос пришёл с серверов Cloudflare.')],
          [$on, __('Капча Cloudflare Turnstile'), $on ? __('Включена.') : __('Выключена: добавьте ключи выше.')],
      ];
      foreach ($items as [$ok, $t, $d]): ?>
        <li class="<?= $ok ? '' : 'is-off' ?>"><?= icon($ok ? 'check' : 'x') ?><div><b><?= e($t) ?></b><small><?= e($d) ?></small></div></li>
      <?php endforeach; ?>
    </ul>
  </section>

  <section class="card">
    <div class="card-head"><h2><?= e(__('Последние попытки входа')) ?></h2></div>
    <?php if (!$attempts): ?>
      <p class="muted"><?= e(__('Попыток входа пока нет.')) ?></p>
    <?php else: ?>
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th><?= e(__('Время')) ?></th><th>E-mail</th><th>IP</th><th><?= e(__('Результат')) ?></th></tr></thead>
          <tbody>
          <?php foreach ($attempts as $a): ?>
            <tr>
              <td class="nowrap"><?= e(fmt_date($a['created_at'], true)) ?></td>
              <td><?= e($a['email']) ?></td>
              <td class="mono"><?= e($a['ip']) ?></td>
              <td><?= $a['success'] ? '<span class="badge badge-green"><i></i>' . e(__('вход')) . '</span>' : '<span class="badge badge-red"><i></i>' . e(__('неверный пароль')) . '</span>' ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>
</div>
<?php admin_footer();
