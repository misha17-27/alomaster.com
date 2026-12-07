<?php
/* Mail (SMTP): where requests from the site are sent and through which server; test letter. */

const SMTP_SECURE = ['ssl' => 'SSL/TLS (465)', 'tls' => 'STARTTLS (587)', 'none' => 'Без шифрования (25)'];

if (is_post() && $action === 'save') {
    $errors = [];
    $notify = trim(post('notify_email'));
    $from = trim(post('mail_from'));
    $host = strtolower(trim(post('smtp_host')));
    $secure = isset(SMTP_SECURE[post('smtp_secure')]) ? post('smtp_secure') : 'ssl';
    $port = (int) post('smtp_port');
    if ($notify !== '' && !filter_var($notify, FILTER_VALIDATE_EMAIL)) $errors[] = __('Неверный адрес в поле «Куда приходят заявки с сайта».');
    if ($from !== '' && !filter_var($from, FILTER_VALIDATE_EMAIL)) $errors[] = __('Неверный адрес отправителя.');
    if ($host !== '' && !preg_match('/^[a-z0-9.-]+$/', $host)) $errors[] = __('SMTP-сервер — это имя вида smtp.gmail.com, без http:// и пробелов.');
    if ($port < 0 || $port > 65535) $errors[] = __('Порт — число от 1 до 65535.');
    if ($errors) {
        foreach ($errors as $er) flash('error', $er);
        $_SESSION['_old'] = array_diff_key($_POST, ['_csrf' => 1, 'smtp_pass' => 1]);
        back_to('mail');
    }
    setting_set('notify_email', $notify);
    setting_set('smtp_host', $host);
    setting_set('smtp_port', $port ? (string) $port : ($secure === 'ssl' ? '465' : ($secure === 'tls' ? '587' : '25')));
    setting_set('smtp_secure', $secure);
    setting_set('smtp_user', str_cut(trim(post('smtp_user')), 190));
    if (post('smtp_pass_clear') === '1') setting_set('smtp_pass', '');
    elseif ((string) ($_POST['smtp_pass'] ?? '') !== '') setting_set('smtp_pass', str_cut((string) $_POST['smtp_pass'], 500));
    setting_set('mail_from', $from);
    setting_set('mail_from_name', str_cut(trim(post('mail_from_name')), 120));
    flash('success', __('Настройки почты сохранены.'));
    back_to('mail');
}

if (is_post() && $action === 'test') {
    $to = trim(post('test_to'));
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        flash('error', __('Укажите адрес получателя.'));
        back_to('mail');
    }
    $_SESSION['mail_test_to'] = $to;
    $site = setting('site_name', 'ALOMaster.com');
    $res = send_mail($to, __('Проверка почты — :site', ['site' => $site]),
        __("Это тестовое письмо из админ-панели :site.\nЕсли вы его получили, письма о новых запросах цены тоже будут приходить.\n\nСпособ отправки: :mode\nВремя: :time", [
            'site' => $site, 'mode' => mail_mode() === 'smtp' ? 'SMTP ' . setting('smtp_host') . ':' . setting('smtp_port') : 'mail()', 'time' => date('d.m.Y H:i'),
        ]));
    if ($res['ok']) flash('success', __('Письмо отправлено на :to. Проверьте входящие и папку «Спам».', ['to' => $to]));
    else flash('error', __('Письмо не отправлено: :err', ['err' => $res['error']]));
    back_to('mail');
}

$old = $_SESSION['_old'] ?? [];
unset($_SESSION['_old']);
$s = settings_all(true);
$v = fn(string $k) => (string) ($old[$k] ?? $s[$k] ?? '');
$mode = mail_mode();
$hasPass = ($s['smtp_pass'] ?? '') !== '';
[$fromNow] = mail_from();

admin_header(__('Почта (SMTP)'), '', e(__('Через какой почтовый сервер сайт отправляет письма: о новых запросах цены и клиентам об их заказах.')));
?>
<div class="stack card-mid">
  <form method="post" action="<?= e(aurl('mail', ['action' => 'save'])) ?>" class="card form" data-dirty autocomplete="off">
    <?= csrf_field() ?>
    <div class="card-head">
      <h2><?= e(__('Отправка почты')) ?> <span class="muted head-note">— <?= e(__('сейчас:')) ?> <b><?= $mode === 'smtp' ? 'SMTP' : e(__('функция mail() хостинга')) ?></b></span></h2>
    </div>
    <?= field_text('notify_email', __('Куда приходят заявки с сайта'), $v('notify_email'), ['type' => 'email', 'placeholder' => 'info@alomaster.com'], e(__('Пусто — письма не отправляются, заявки всё равно сохраняются в разделе «Запросы цены».'))) ?>
    <div class="cols-3">
      <?= field_text('smtp_host', __('SMTP-сервер'), $v('smtp_host'), ['placeholder' => 'mail.alomaster.com', 'spellcheck' => 'false']) ?>
      <?= field_text('smtp_port', __('Порт'), $v('smtp_port'), ['type' => 'number', 'min' => 1, 'max' => 65535, 'placeholder' => '465']) ?>
      <?= field_select('smtp_secure', __('Шифрование'), array_map('__', SMTP_SECURE), $v('smtp_secure') ?: 'ssl', ['data-port-for' => 'smtp_port']) ?>
    </div>
    <div class="cols-2">
      <?= field_text('smtp_user', __('Пользователь (полный адрес почты)'), $v('smtp_user'), ['placeholder' => 'info@alomaster.com', 'autocomplete' => 'off', 'spellcheck' => 'false']) ?>
      <div class="field"><label for="smtp-pass"><span><?= e(__('Пароль')) ?></span></label>
        <span class="pass-wrap"><input type="password" id="smtp-pass" name="smtp_pass" value="" autocomplete="new-password" placeholder="<?= e($hasPass ? __('сохранён — оставьте пустым, чтобы не менять') : __('пароль почтового ящика')) ?>">
          <button type="button" class="pass-eye" data-toggle-pass aria-label="<?= e(__('Показать пароль')) ?>"><?= icon('eye') ?></button></span>
        <?php if ($hasPass): ?><label class="check check-sm pass-clear"><input type="checkbox" name="smtp_pass_clear" value="1"><span><?= e(__('Удалить сохранённый пароль')) ?></span></label><?php endif; ?>
      </div>
      <?= field_text('mail_from', __('Адрес отправителя'), $v('mail_from'), ['type' => 'email', 'placeholder' => $fromNow], e(__('Лучше тот же, что «Пользователь»: иначе почтовые службы могут отправить письмо в спам.'))) ?>
      <?= field_text('mail_from_name', __('Имя отправителя'), $v('mail_from_name'), ['placeholder' => setting('site_name', 'ALOMaster.com')]) ?>
    </div>
    <p class="hint"><?= e(__('Пустое поле «SMTP-сервер» — письма уходят функцией mail() хостинга (часто попадают в спам). Для Gmail: smtp.gmail.com, порт 465, SSL/TLS и «пароль приложения» из настроек Google-аккаунта, а не обычный пароль.')) ?></p>
    <div class="form-bar">
      <button class="btn btn-primary" type="submit"><?= icon('check') ?><span><?= e(__('Сохранить')) ?></span></button>
    </div>
  </form>

  <form method="post" action="<?= e(aurl('mail', ['action' => 'test'])) ?>" class="card form">
    <?= csrf_field() ?>
    <div class="card-head"><h2><?= e(__('Проверка отправки')) ?></h2></div>
    <p class="hint"><?= e(__('Отправим тестовое письмо, чтобы убедиться, что настройки верные. Сначала сохраните настройки выше.')) ?></p>
    <div class="inline-row">
      <?= field_text('test_to', __('Адрес получателя'), (string) ($_SESSION['mail_test_to'] ?? current_admin()['email'] ?? ''), ['type' => 'email', 'required' => true]) ?>
      <button class="btn btn-ghost" type="submit"><?= icon('mail') ?><span><?= e(__('Отправить тест')) ?></span></button>
    </div>
  </form>

  <section class="card">
    <div class="card-head"><h2><?= e(__('Письма клиентам о заказах')) ?></h2></div>
    <p class="hint"><?= e(__('Если в заказе указан e-mail клиента, он получает письмо при приёме устройства и при каждой смене статуса, на выбранном языке: статус, стоимость и ссылку на отслеживание. Ответ клиента придёт на e-mail из «Настроек».')) ?></p>
    <p><a class="link" href="<?= e(aurl('pages', ['id' => 'common'])) ?>"><?= e(__('Изменить тексты писем')) ?></a></p>
  </section>
</div>
<?php admin_footer();
