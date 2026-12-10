<?php
/* Orders with tracking codes: list, create/edit, view with status history, receipt print. */

function order_with_customer(int $id): ?array
{
    return row('SELECT o.*, c.name AS cname, c.phone AS cphone, c.email AS cemail, c.lang AS clang FROM orders o LEFT JOIN customers c ON c.id = o.customer_id WHERE o.id = ?', [$id]);
}

function log_status(int $orderId, string $status, string $note = ''): void
{
    insert('order_logs', ['order_id' => $orderId, 'status' => $status, 'note' => $note, 'admin_id' => current_admin()['id'] ?? 0, 'created_at' => now()]);
}

/* Full address of a site page, e.g. site_link('izleme') -> https://alomaster.com/izleme */
function site_link(string $path = ''): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    return $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'alomaster.com') . url($path);
}

/* Tracking page of the order, in the customer's language (az has no prefix: /izleme, /ru/izleme, /en/izleme). */
function tracking_link(string $code, string $lang = 'az'): string
{
    return site_link(($lang !== 'az' && in_array($lang, LANGS, true) ? $lang . '/' : '') . 'izleme?kod=' . rawurlencode($code));
}

/*
 * Letter to the customer about the order, in the customer's language: "device received" for a new order,
 * otherwise "status changed". Texts: Admin → Pages → Shared texts → «Письма клиенту о заказе».
 * Returns null when the customer has no e-mail, else ['ok', 'error', 'to'].
 */
function order_mail(int $id, bool $isNew): ?array
{
    $o = order_with_customer($id);
    $to = trim((string) ($o['cemail'] ?? ''));
    if (!$o || !filter_var($to, FILTER_VALIDATE_EMAIL)) return null;
    $lang = in_array($o['clang'] ?? '', LANGS, true) ? $o['clang'] : 'az';
    $status = status_label($o['status'], $lang);
    // texts from the editor: <br> is a line break, <1>…</1> highlight marks mean nothing in a letter
    $txt = fn(string $key) => trim(strtr(preg_replace('~</?\d>~', '', preg_replace('~<br\s*/?>~i', "\n", t($key, $lang))), [
        '{name}' => trim((string) $o['cname']), '{device}' => trim((string) $o['device']), '{code}' => (string) $o['code'], '{status}' => $status,
    ]));

    $facts = [t('trk.code', $lang) . ': ' . $o['code'], t('trk.device', $lang) . ': ' . trim((string) $o['device']), t('trk.status', $lang) . ': ' . $status];
    if ($o['status'] === 'waiting' && ($reason = wait_reason_in($o, $lang)) !== '') $facts[] = t('trk.reason', $lang) . ': ' . $reason;
    if ($o['total_cost'] !== null && $o['total_cost'] !== '' && (float) $o['total_cost'] > 0) $facts[] = t('trk.cost', $lang) . ': ' . money($o['total_cost']);
    $contacts = implode(' · ', array_filter([trim(setting('phone')), trim(setting('email'))]));

    $body = $txt($isNew ? 'mail.newText' : 'mail.statusText') . "\n\n" . implode("\n", $facts)
        . "\n\n" . $txt('mail.link') . "\n" . tracking_link((string) $o['code'], $lang)
        . "\n\n" . $txt('mail.sign') . "\n" . ($contacts !== '' ? $contacts . "\n" : '') . site_link($lang === 'az' ? '' : $lang);
    $res = send_mail($to, $txt($isNew ? 'mail.newSubj' : 'mail.statusSubj'), $body, trim(setting('email')));
    return $res + ['to' => $to];
}

/* History note, plus "✉ address" when the customer got a letter about this status (the history is never shown to the customer). */
function log_note(string $note, ?array $sent): string
{
    return trim($note . (!empty($sent['ok']) ? ($note !== '' ? ' · ' : '') . '✉ ' . $sent['to'] : ''));
}

function flash_mail(?array $sent): void
{
    if ($sent === null) return;
    if ($sent['ok']) flash('success', __('Письмо клиенту отправлено: :e', ['e' => $sent['to']]));
    else flash('error', __('Письмо клиенту (:mail) не отправлено: :why Проверьте настройки в разделе «Почта (SMTP)».', ['mail' => $sent['to'], 'why' => $sent['error']]));
}

function order_wa_text(array $o): string
{
    $tpl = setting('wa_order_text', "Salam, {name}! {device} cihazınız ALOMaster.com servisinə qəbul edildi.\nİzləmə kodu: {code}\nStatus: {status}\nOnlayn izləmək üçün: {link}");
    return strtr($tpl, [
        '{name}' => (string) $o['cname'], '{device}' => (string) $o['device'], '{code}' => (string) $o['code'],
        '{status}' => status_label($o['status'], 'az'), '{link}' => tracking_link((string) $o['code']),
        '{cost}' => $o['total_cost'] !== null && $o['total_cost'] !== '' ? money($o['total_cost']) : '',
    ]);
}

/* Posted waiting reason as order columns (AZ goes to wait_reason); none unless the status is "waiting". */
function posted_wait_reasons(string $status): array
{
    $waiting = $status === 'waiting';
    $get = fn(string $l) => $waiting ? str_cut(post('wait_reason_' . $l, $l === 'az' ? post('wait_reason') : ''), 2000) : '';
    return ['wait_reason' => $get('az'), 'wait_reason_ru' => $get('ru'), 'wait_reason_en' => $get('en')];
}

/* Waiting reason in three languages with AZ / RU / EN tabs: the customer reads it in the language of the site or of the letters. */
function wait_reason_fields(array $o): string
{
    $r = wait_reasons($o);
    $label = __('Причина ожидания (видна клиенту)');
    $out = '<div class="field field-ml"><div class="field-ml-head"><span>' . e($label) . '</span>' . lang_tabs() . '</div>';
    foreach (LANGS as $i => $l) {
        $ph = $l === 'az' ? __('Например: ожидаем поставку детали') : __('Пусто — клиент увидит текст на AZ');
        $out .= '<div class="ml-pane" data-lang="' . $l . '"' . ($i ? ' hidden' : '') . '><textarea name="wait_reason_' . $l . '" rows="2" lang="' . $l . '"'
            . ' aria-label="' . e($label . ' · ' . strtoupper($l)) . '" placeholder="' . e($ph) . '">' . e($r[$l]) . '</textarea></div>';
    }
    return $out . '<small>' . e(__('Клиент видит причину на языке сайта и писем. Если перевода нет, показывается текст на AZ.')) . '</small></div>';
}

/* Back to the list tab the button was pressed on. */
function orders_back(): never
{
    $tab = post('tab');
    back_to('orders', $tab === 'trash' || $tab === 'active' || in_array($tab, ORDER_STATUSES, true) ? ['status' => $tab] : []);
}

/* Deletes an order for good, with its status history. */
function purge_order(int $id): void
{
    q('DELETE FROM order_logs WHERE order_id = ?', [$id]);
    q('UPDATE price_requests SET order_id = 0 WHERE order_id = ?', [$id]);
    delete_row('orders', $id);
}

function status_options(): array
{
    $o = [];
    foreach (order_statuses() as $k => $s) $o[$k] = $s[admin_lang()] ?? $s['az'];
    return $o;
}

/* ---------- POST actions ---------- */

if (is_post() && $action === 'save') {
    $old = $id ? row('SELECT * FROM orders WHERE id = ?', [$id]) : null;
    if ($old && $old['deleted_at']) { flash('error', __('Заказ в корзине — сначала восстановите его.')); back_to('orders', ['action' => 'view', 'id' => $id]); }
    $name = str_cut(post('customer_name'), 190);
    $phone = str_cut(post('customer_phone'), 60);
    $email = str_cut(post('customer_email'), 190);
    $mlang = in_array(post('customer_lang'), LANGS, true) ? post('customer_lang') : 'az';
    $code = normalize_code(post('code'));
    $status = in_array(post('status'), ORDER_STATUSES, true) ? post('status') : 'received';
    $errors = [];

    if ($name === '') $errors[] = __('Укажите имя клиента.');
    if (normalize_phone($phone) === '') $errors[] = __('Укажите телефон клиента.');
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = __('Неверный e-mail клиента.');
    if (post('device') === '') $errors[] = __('Укажите марку и модель устройства.');
    if ($code === '') $code = $old['code'] ?? generate_order_code();
    if (val('SELECT COUNT(*) FROM orders WHERE code = ? AND id <> ?', [$code, $id])) $errors[] = __('Код :c уже используется.', ['c' => $code]);
    $cost = str_replace([' ', ','], ['', '.'], post('total_cost'));
    if ($cost !== '' && !is_numeric($cost)) $errors[] = __('Стоимость должна быть числом.');
    foreach (['received_at', 'delivered_at'] as $df) {
        if (post($df) !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', post($df))) $errors[] = __('Неверная дата.');
    }

    if ($errors) {
        foreach (array_unique($errors) as $er) flash('error', $er);
        $_SESSION['_old'] = array_diff_key($_POST, ['_csrf' => 1]);
        back_to('orders', ['action' => $id ? 'edit' : 'new', 'id' => $id ?: null]);
    }

    // customer: the one picked in the form if the phone still matches, otherwise found/created by phone
    $cid = (int) post('customer_id');
    $picked = $cid ? row('SELECT * FROM customers WHERE id = ?', [$cid]) : null;
    if ($picked && $picked['phone_norm'] === normalize_phone($phone)) {
        $cu = ['name' => $name, 'phone' => $phone, 'email' => $email, 'lang' => $mlang];
    } else {
        $cid = find_or_create_customer($name, $phone);
        $picked = row('SELECT * FROM customers WHERE id = ?', [$cid]);
        // a customer found by phone keeps the stored e-mail unless a new one is typed
        $cu = $email !== '' ? ['email' => $email, 'lang' => $mlang] : [];
    }
    $cu = array_filter($cu, fn($val, $k) => (string) ($picked[$k] ?? '') !== $val, ARRAY_FILTER_USE_BOTH);
    if ($cu) update('customers', $cu + ['updated_at' => now()], $cid);

    $data = [
        'code' => $code, 'customer_id' => $cid,
        'device' => str_cut(post('device'), 250),
        'received_at' => post('received_at') ?: date('Y-m-d'),
        'problem' => str_cut(post('problem'), 5000),
        'services_done' => str_cut(post('services_done'), 5000),
        'parts_replaced' => str_cut(post('parts_replaced'), 5000),
        'total_cost' => $cost === '' ? null : number_format((float) $cost, 2, '.', ''),
        'delivered_at' => post('delivered_at') ?: ($status === 'delivered' ? date('Y-m-d') : null),
        'status' => $status,
        'admin_note' => str_cut(post('admin_note'), 5000),
        'updated_at' => now(),
    ] + posted_wait_reasons($status);
    // the customer gets a letter about a new order and about every status change (when the box is ticked and there is an e-mail)
    $notify = post('notify') === '1';
    $sent = null;
    if ($old) {
        update('orders', $data, $id);
        if ($old['status'] !== $status) {
            $sent = $notify ? order_mail($id, false) : null;
            log_status($id, $status, log_note(wait_reason_in($data, 'az'), $sent));
        }
        flash('success', __('Заказ :c сохранён.', ['c' => $code]));
    } else {
        $data['created_at'] = now();
        $id = insert('orders', $data);
        $sent = $notify ? order_mail($id, true) : null;
        log_status($id, $status, log_note(wait_reason_in($data, 'az'), $sent));
        $reqId = (int) post('from_request');
        if ($reqId) q("UPDATE price_requests SET order_id = ?, status = 'done' WHERE id = ?", [$id, $reqId]);
        flash('success', __('Заказ создан. Код отслеживания: :c', ['c' => $code]));
    }
    flash_mail($sent);
    back_to('orders', ['action' => 'view', 'id' => $id]);
}

if (is_post() && $action === 'status' && $id) {
    $o = row('SELECT * FROM orders WHERE id = ? AND deleted_at IS NULL', [$id]);
    $status = post('status');
    if ($o && in_array($status, ORDER_STATUSES, true)) {
        $reasons = posted_wait_reasons($status);
        $reason = wait_reason_in($reasons, 'az'); // for the history: the AZ text, or the one that was written
        $upd = ['status' => $status, 'updated_at' => now()] + $reasons;
        if ($status === 'delivered' && !$o['delivered_at']) $upd['delivered_at'] = date('Y-m-d');
        update('orders', $upd, $id);
        // a letter only when the customer has something new to read: another status or a new reason for the hold
        // in the language of their letters (adding a translation for another language sends nothing)
        $clang = (string) val('SELECT lang FROM customers WHERE id = ?', [$o['customer_id']]);
        $clang = in_array($clang, LANGS, true) ? $clang : 'az';
        $changed = $o['status'] !== $status || ($status === 'waiting' && wait_reason_in($reasons, $clang) !== wait_reason_in($o, $clang));
        $sent = $changed && post('notify') === '1' ? order_mail($id, false) : null;
        log_status($id, $status, log_note(trim($reason . (post('note') !== '' ? ($reason ? ' — ' : '') . str_cut(post('note'), 1000) : '')), $sent));
        flash('success', __('Статус обновлён.'));
        flash_mail($sent);
    }
    back_to('orders', ['action' => 'view', 'id' => $id]);
}

/*
 * Deleting puts an order into the trash: it leaves the lists, the dashboard and the tracking page and can be restored.
 * Only an administrator deletes for good, so a mistake by a manager can always be undone.
 */
if (is_post() && $action === 'delete' && $id) {
    if ($o = row('SELECT id, code FROM orders WHERE id = ? AND deleted_at IS NULL', [$id])) {
        update('orders', ['deleted_at' => now()], $id);
        flash('success', __('Заказ :c перемещён в корзину. Его можно восстановить на вкладке «Корзина».', ['c' => $o['code']]));
    }
    orders_back();
}

if (is_post() && $action === 'restore' && $id) {
    if ($o = row('SELECT id, code FROM orders WHERE id = ? AND deleted_at IS NOT NULL', [$id])) {
        q('UPDATE orders SET deleted_at = NULL WHERE id = ?', [$id]);
        flash('success', __('Заказ :c восстановлен.', ['c' => $o['code']]));
    }
    post('tab') === 'view' ? back_to('orders', ['action' => 'view', 'id' => $id]) : orders_back();
}

if (is_post() && $action === 'purge' && $id) {
    if (admin_role() !== 'admin') flash('error', __('Удалить заказ навсегда может только администратор.'));
    elseif ($o = row('SELECT id, code FROM orders WHERE id = ? AND deleted_at IS NOT NULL', [$id])) {
        purge_order($id);
        flash('success', __('Заказ :c удалён навсегда.', ['c' => $o['code']]));
    }
    back_to('orders', ['status' => 'trash']);
}

if (is_post() && $action === 'empty_trash') {
    if (admin_role() !== 'admin') flash('error', __('Удалить заказ навсегда может только администратор.'));
    else {
        $ids = array_column(rows('SELECT id FROM orders WHERE deleted_at IS NOT NULL'), 'id');
        foreach ($ids as $tid) purge_order((int) $tid);
        flash('success', __('Корзина очищена, удалено заказов: :n.', ['n' => count($ids)]));
    }
    back_to('orders', ['status' => 'trash']);
}

/* ---------- print receipt ---------- */

if ($action === 'print' && $id && ($o = order_with_customer($id))) {
    ?><!DOCTYPE html>
<html lang="az"><head><meta charset="UTF-8"><title><?= e($o['code']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Onest:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/admin.css?v=<?= @filemtime(PUBLIC_DIR . '/admin/assets/admin.css') ?>">
</head><body class="print-page" onload="window.print()">
<div class="receipt">
  <div class="rc-head">
    <div class="rc-logo"><span class="lg-a">alo</span><span class="lg-m">master</span><span class="lg-c">.com</span></div>
    <div class="rc-contacts"><?= e(setting('phone')) ?><br><?= e(setting('email')) ?><br><?= e(setting('hours')) ?></div>
  </div>
  <h1>Təhvil-təslim aktı / Акт приёма</h1>
  <div class="rc-code"><span>İzləmə kodu</span><b><?= e($o['code']) ?></b></div>
  <table class="rc-table">
    <tr><th>Müştəri</th><td><?= e($o['cname']) ?></td></tr>
    <tr><th>Telefon</th><td><?= e($o['cphone']) ?></td></tr>
    <?php if ($o['cemail']): ?><tr><th>E-poçt</th><td><?= e($o['cemail']) ?></td></tr><?php endif; ?>
    <tr><th>Texnika (marka, model)</th><td><?= e($o['device']) ?></td></tr>
    <tr><th>Qəbul tarixi</th><td><?= e(fmt_date($o['received_at'])) ?></td></tr>
    <tr><th>Problem</th><td><?= nl2br(e($o['problem'])) ?></td></tr>
    <?php if ($o['services_done']): ?><tr><th>Göstərilən xidmətlər</th><td><?= nl2br(e($o['services_done'])) ?></td></tr><?php endif; ?>
    <?php if ($o['parts_replaced']): ?><tr><th>Dəyişdirilən detallar</th><td><?= nl2br(e($o['parts_replaced'])) ?></td></tr><?php endif; ?>
    <?php if ($o['total_cost'] !== null && $o['total_cost'] !== ''): ?><tr><th>Ümumi xərc</th><td><?= e(money($o['total_cost'])) ?></td></tr><?php endif; ?>
    <tr><th>Status</th><td><?= e(status_label($o['status'], 'az')) ?></td></tr>
  </table>
  <p class="rc-note">Cihazınızın statusunu istənilən an onlayn izləyin: <b><?= e(tracking_link($o['code'])) ?></b></p>
  <div class="rc-sign"><div>Təhvil verdi (müştəri)<span></span></div><div>Qəbul etdi (servis)<span></span></div></div>
</div>
</body></html>
<?php
    exit;
}

/* ---------- view ---------- */

if ($action === 'view' && $id) {
    $o = order_with_customer($id);
    if (!$o) { flash('error', __('Заказ не найден.')); back_to('orders'); }
    $logs = rows('SELECT l.*, a.name AS aname FROM order_logs l LEFT JOIN admins a ON a.id = l.admin_id WHERE l.order_id = ? ORDER BY l.id DESC', [$id]);
    $trashed = !empty($o['deleted_at']);
    $other = (int) val('SELECT COUNT(*) FROM orders WHERE customer_id = ? AND id <> ? AND deleted_at IS NULL', [$o['customer_id'], $id]);
    $link = tracking_link($o['code']);
    $wa = wa_link($o['cphone'], order_wa_text($o));

    admin_header(__('Заказ') . ' ' . $o['code'],
        btn(aurl('orders', $trashed ? ['status' => 'trash'] : []), __('К списку'), 'back')
        . btn(aurl('orders', ['action' => 'print', 'id' => $id]), __('Печать акта'), 'print', 'btn-ghost', 'target="_blank"')
        . ($wa && !$trashed ? btn($wa, __('Отправить клиенту в WhatsApp'), 'wa', 'btn-wa', 'target="_blank" rel="noopener"') : '')
        . (!$trashed ? btn(aurl('orders', ['action' => 'edit', 'id' => $id]), __('Редактировать'), 'edit', 'btn-primary') : ''),
        status_badge($o['status']) . ' <span class="muted">' . e(__('Обновлён')) . ' ' . e(fmt_date($o['updated_at'], true)) . '</span>');
    ?>
    <?php if ($trashed): ?>
      <div class="alert alert-warn trash-note"><?= icon('trash') ?>
        <span><?= e(__('Заказ в корзине с :d. Клиент не видит его на сайте, в списках и сводке его нет.', ['d' => fmt_date($o['deleted_at'], true)])) ?></span>
        <span class="btn-row">
          <?= post_btn(aurl('orders', ['action' => 'restore', 'id' => $id]), __('Восстановить'), 'restore', 'btn-primary btn-sm', '', ['tab' => 'view']) ?>
          <?php if (admin_role() === 'admin'): ?>
            <?= post_btn(aurl('orders', ['action' => 'purge', 'id' => $id]), __('Удалить навсегда'), 'trash', 'btn-ghost btn-danger btn-sm', __('Удалить заказ :c навсегда, вместе с историей? Это нельзя отменить.', ['c' => $o['code']])) ?>
          <?php endif; ?>
        </span>
      </div>
    <?php endif; ?>
    <div class="grid-main">
      <div class="stack">
        <section class="card">
          <div class="card-head"><h2><?= e(__('Детали ремонта')) ?></h2></div>
          <dl class="details">
            <div><dt><?= e(__('Устройство (марка, модель)')) ?></dt><dd><b><?= e($o['device']) ?></b></dd></div>
            <div><dt><?= e(__('Дата приёма')) ?></dt><dd><?= e(fmt_date($o['received_at'])) ?></dd></div>
            <div><dt><?= e(__('Дата выдачи')) ?></dt><dd><?= e(fmt_date($o['delivered_at'])) ?></dd></div>
            <div><dt><?= e(__('Общая стоимость')) ?></dt><dd><b><?= e(money($o['total_cost'])) ?></b></dd></div>
            <div class="full"><dt><?= e(__('Проблема')) ?></dt><dd><?= nl2br(e($o['problem'] ?: '—')) ?></dd></div>
            <div class="full"><dt><?= e(__('Выполненные работы')) ?></dt><dd><?= nl2br(e($o['services_done'] ?: '—')) ?></dd></div>
            <div class="full"><dt><?= e(__('Заменённые детали')) ?></dt><dd><?= nl2br(e($o['parts_replaced'] ?: '—')) ?></dd></div>
            <?php $wr = array_filter(wait_reasons($o), 'strlen'); if ($o['status'] === 'waiting' && $wr): ?>
              <div class="full"><dt><?= e(__('Причина ожидания')) ?></dt><dd class="callout callout-violet wait-langs">
                <?php foreach ($wr as $l => $txt): ?><p><?php if (count($wr) > 1 || $l !== 'az'): ?><b class="lang-mark"><?= strtoupper($l) ?></b><?php endif; ?><?= nl2br(e($txt)) ?></p><?php endforeach; ?>
              </dd></div>
            <?php endif; ?>
            <?php if ($o['admin_note']): ?>
              <div class="full"><dt><?= e(__('Внутренняя заметка')) ?></dt><dd class="callout"><?= nl2br(e($o['admin_note'])) ?></dd></div>
            <?php endif; ?>
          </dl>
        </section>

        <?php if (!$trashed): ?>
        <section class="card">
          <div class="card-head"><h2><?= e(__('Ссылка для клиента')) ?></h2></div>
          <div class="copy-row">
            <input type="text" readonly value="<?= e($link) ?>" id="trk-link">
            <button type="button" class="btn btn-ghost" data-copy="#trk-link"><?= icon('copy') ?><span><?= e(__('Копировать')) ?></span></button>
          </div>
          <p class="hint"><?= e(__('Клиент вводит код :c на сайте и видит статус, работы, детали и стоимость. Внутренняя заметка клиенту не показывается.', ['c' => $o['code']])) ?></p>
        </section>
        <?php endif; ?>
      </div>

      <div class="stack">
        <section class="card">
          <div class="card-head"><h2><?= e(__('Клиент')) ?></h2></div>
          <div class="person">
            <span class="avatar avatar-lg"><?= e(mb_strtoupper(mb_substr($o['cname'] ?: '?', 0, 1))) ?></span>
            <div><b><?= e($o['cname'] ?: '—') ?></b><a href="<?= e(tel_href($o['cphone'])) ?>"><?= e($o['cphone']) ?></a>
              <?php if ($o['cemail']): ?><a href="mailto:<?= e($o['cemail']) ?>"><?= e($o['cemail']) ?></a><?php endif; ?></div>
          </div>
          <div class="btn-row">
            <?= btn(aurl('customers', ['action' => 'view', 'id' => $o['customer_id']]), $other ? __('Все заказы клиента (:n)', ['n' => $other + ($trashed ? 0 : 1)]) : __('Карточка клиента'), 'customers', 'btn-ghost btn-sm') ?>
            <?php if ($p = tel_href($o['cphone'])): ?><?= btn($p, __('Позвонить'), 'phone', 'btn-ghost btn-sm') ?><?php endif; ?>
          </div>
        </section>

        <?php if (!$trashed): ?>
        <section class="card">
          <div class="card-head"><h2><?= e(__('Изменить статус')) ?></h2></div>
          <form method="post" action="<?= e(aurl('orders', ['action' => 'status', 'id' => $id])) ?>" class="form">
            <?= csrf_field() ?>
            <?= field_select('status', __('Новый статус'), status_options(), $o['status'], ['data-status-select' => true]) ?>
            <div data-wait-box <?= $o['status'] === 'waiting' ? '' : 'hidden' ?>>
              <?= wait_reason_fields($o) ?>
            </div>
            <?= field_text('note', __('Комментарий в историю (необязательно)'), '') ?>
            <?php if ($o['cemail']): ?>
              <?= field_check('notify', __('Сообщить клиенту по e-mail'), true, $o['cemail'] . ' · ' . strtoupper(in_array($o['clang'], LANGS, true) ? $o['clang'] : 'az')) ?>
            <?php else: ?>
              <p class="hint"><?= e(__('У клиента нет e-mail, поэтому письма о статусе не отправляются.')) ?> <a class="link" href="<?= e(aurl('orders', ['action' => 'edit', 'id' => $id])) ?>"><?= e(__('Добавить e-mail')) ?></a></p>
            <?php endif; ?>
            <button class="btn btn-primary btn-block" type="submit"><?= icon('check') ?><span><?= e(__('Обновить статус')) ?></span></button>
          </form>
        </section>
        <?php endif; ?>

        <section class="card">
          <div class="card-head"><h2><?= e(__('История статусов')) ?></h2></div>
          <ol class="timeline">
            <?php foreach ($logs as $l): $c = order_statuses()[$l['status']]['color'] ?? 'gray'; ?>
              <li class="tl-<?= e($c) ?>">
                <b><?= e(status_label($l['status'], admin_lang())) ?></b>
                <?php if ($l['note']): ?><p><?= e($l['note']) ?></p><?php endif; ?>
                <small><?= e(fmt_date($l['created_at'], true)) ?><?= $l['aname'] ? ' · ' . e($l['aname']) : '' ?></small>
              </li>
            <?php endforeach; ?>
          </ol>
        </section>

        <?php if (!$trashed): ?>
          <?= post_btn(aurl('orders', ['action' => 'delete', 'id' => $id]), __('Удалить заказ'), 'trash', 'btn-ghost btn-danger btn-block', __('Переместить заказ :c в корзину? Его можно будет восстановить.', ['c' => $o['code']])) ?>
        <?php endif; ?>
      </div>
    </div>
    <?php
    admin_footer();
    return;
}

/* ---------- form ---------- */

if ($action === 'new' || ($action === 'edit' && $id)) {
    $o = $id ? order_with_customer($id) : null;
    if ($action === 'edit' && !$o) { flash('error', __('Заказ не найден.')); back_to('orders'); }
    if ($o && $o['deleted_at']) { flash('error', __('Заказ в корзине — сначала восстановите его.')); back_to('orders', ['action' => 'view', 'id' => $id]); }
    $v = $o ? $o + ['customer_name' => $o['cname'], 'customer_phone' => $o['cphone'], 'customer_email' => $o['cemail'], 'customer_lang' => $o['clang']] : [
        'code' => generate_order_code(), 'received_at' => date('Y-m-d'), 'status' => 'received',
    ];
    if (!$o && ($rid = (int) ($_GET['from_request'] ?? 0)) && ($rq = row('SELECT * FROM price_requests WHERE id = ?', [$rid]))) {
        // a known customer (same phone) keeps their e-mail
        $known = row('SELECT * FROM customers WHERE phone_norm = ? ORDER BY id LIMIT 1', [normalize_phone($rq['phone'])]);
        $v += ['customer_name' => $rq['name'], 'customer_phone' => $rq['phone'], 'device' => $rq['device'],
            'customer_email' => $known['email'] ?? '', 'customer_lang' => ($known['lang'] ?? '') ?: $rq['lang'],
            'problem' => trim($rq['problem'] . ($rq['message'] ? "\n\n" . $rq['message'] : '')), 'from_request' => $rid];
    }
    if (!$o && ($cid = (int) ($_GET['customer'] ?? 0)) && ($c = row('SELECT * FROM customers WHERE id = ?', [$cid]))) {
        $v += ['customer_id' => $cid, 'customer_name' => $c['name'], 'customer_phone' => $c['phone'], 'customer_email' => $c['email'], 'customer_lang' => $c['lang']];
    }
    if (!empty($_SESSION['_old'])) { $v = array_merge($v, $_SESSION['_old']); unset($_SESSION['_old']); }

    admin_header($o ? __('Редактировать заказ :c', ['c' => $o['code']]) : __('Новый заказ'),
        btn($o ? aurl('orders', ['action' => 'view', 'id' => $id]) : aurl('orders'), __('Назад'), 'back'));
    ?>
    <form method="post" action="<?= e(aurl('orders', ['action' => 'save', 'id' => $id ?: null])) ?>" class="form form-cols" data-dirty autocomplete="off">
      <?= csrf_field() ?>
      <input type="hidden" name="customer_id" value="<?= e($v['customer_id'] ?? '') ?>" data-customer-id>
      <?php if (!empty($v['from_request'])): ?><input type="hidden" name="from_request" value="<?= (int) $v['from_request'] ?>"><?php endif; ?>
      <div class="form-main stack">
        <section class="card">
          <div class="card-head"><h2><?= e(__('Клиент')) ?></h2><span class="hint-inline"><?= e(__('Начните вводить имя или телефон — найдём клиента в базе')) ?></span></div>
          <div class="cols-2">
            <div class="ac-wrap">
              <?= field_text('customer_name', __('Имя клиента'), $v['customer_name'] ?? '', ['required' => true, 'data-ac' => 'name']) ?>
              <div class="ac-list" hidden></div>
            </div>
            <div class="ac-wrap">
              <?= field_text('customer_phone', __('Телефон клиента'), $v['customer_phone'] ?? '', ['required' => true, 'type' => 'tel', 'placeholder' => '050 123 45 67', 'data-ac' => 'phone']) ?>
              <div class="ac-list" hidden></div>
            </div>
          </div>
          <div class="cols-2">
            <?= field_text('customer_email', __('E-mail клиента'), $v['customer_email'] ?? '', ['type' => 'email', 'placeholder' => 'ad@example.com', 'spellcheck' => 'false'],
                e(__('Необязательно. Сюда приходят письма о приёме устройства и о каждой смене статуса.'))) ?>
            <?= field_select('customer_lang', __('Язык писем клиенту'), MAIL_LANGS, in_array($v['customer_lang'] ?? '', LANGS, true) ? $v['customer_lang'] : 'az') ?>
          </div>
        </section>
        <section class="card">
          <div class="card-head"><h2><?= e(__('Устройство и ремонт')) ?></h2></div>
          <?= field_text('device', __('Марка и модель устройства'), $v['device'] ?? '', ['required' => true, 'placeholder' => 'HP Pavilion 15']) ?>
          <?= field_textarea('problem', __('Проблема'), $v['problem'] ?? '', ['rows' => 3]) ?>
          <?= field_textarea('services_done', __('Выполненные работы'), $v['services_done'] ?? '', ['rows' => 3]) ?>
          <?= field_textarea('parts_replaced', __('Заменённые детали'), $v['parts_replaced'] ?? '', ['rows' => 2]) ?>
          <?= field_textarea('admin_note', __('Внутренняя заметка (клиент не видит)'), $v['admin_note'] ?? '', ['rows' => 2]) ?>
        </section>
      </div>
      <aside class="form-side">
        <section class="card">
          <?= field_text('code', __('Код отслеживания'), $v['code'] ?? '', ['class' => 'mono'], e(__('Создаётся автоматически, можно изменить.'))) ?>
          <?= field_select('status', __('Статус'), status_options(), $v['status'] ?? 'received', ['data-status-select' => true]) ?>
          <div data-wait-box <?= ($v['status'] ?? '') === 'waiting' ? '' : 'hidden' ?>>
            <?= wait_reason_fields($v) ?>
          </div>
          <div class="cols-2">
            <?= field_text('received_at', __('Дата приёма'), $v['received_at'] ?? '', ['type' => 'date']) ?>
            <?= field_text('delivered_at', __('Дата выдачи'), $v['delivered_at'] ?? '', ['type' => 'date']) ?>
          </div>
          <?= field_text('total_cost', __('Общая стоимость, ₼'), $v['total_cost'] ?? '', ['inputmode' => 'decimal', 'placeholder' => '0.00']) ?>
          <?= field_check('notify', __('Сообщить клиенту по e-mail'), ($v['notify'] ?? '1') === '1',
              $o ? __('Письмо уйдёт, если статус изменится и у клиента есть e-mail.') : __('Письмо о приёме устройства, если указан e-mail.')) ?>
        </section>
        <div class="form-bar">
          <button class="btn btn-primary" type="submit"><?= icon('check') ?><span><?= e($o ? __('Сохранить') : __('Создать заказ')) ?></span></button>
        </div>
      </aside>
    </form>
    <?php
    admin_footer();
    return;
}

/* ---------- list ---------- */

$statusF = (string) ($_GET['status'] ?? '');
$search = trim((string) ($_GET['q'] ?? ''));
$trash = $statusF === 'trash';
$isAdmin = admin_role() === 'admin';
$where = [$trash ? 'o.deleted_at IS NOT NULL' : 'o.deleted_at IS NULL'];
$params = [];
if ($statusF === 'active') {
    $where[] = "o.status IN ('received','repair','waiting')";
} elseif (in_array($statusF, ORDER_STATUSES, true)) {
    $where[] = 'o.status = ?';
    $params[] = $statusF;
}
if ($search !== '') {
    $like = like($search);
    $digits = preg_replace('/\D+/', '', $search);
    $w = "(o.code LIKE ? ESCAPE '!' OR o.device LIKE ? ESCAPE '!' OR c.name LIKE ? ESCAPE '!' OR c.phone LIKE ? ESCAPE '!'";
    array_push($params, $like, $like, $like, $like);
    if (strlen($digits) >= 3) {
        $w .= ' OR c.phone_norm LIKE ?';
        $params[] = '%' . (strlen($digits) >= 9 ? substr(normalize_phone($digits), -9) : $digits) . '%';
    }
    $where[] = $w . ')';
}
$sqlWhere = 'WHERE ' . implode(' AND ', $where);
$total = (int) val("SELECT COUNT(*) FROM orders o LEFT JOIN customers c ON c.id = o.customer_id $sqlWhere", $params);
$p = paginate($total, 25);
$orderBy = $trash ? 'o.deleted_at DESC, o.id DESC' : 'o.id DESC';
$list = rows("SELECT o.*, c.name AS cname, c.phone AS cphone FROM orders o LEFT JOIN customers c ON c.id = o.customer_id $sqlWhere ORDER BY $orderBy LIMIT {$p['per']} OFFSET {$p['offset']}", $params);

$counts = ['' => (int) val('SELECT COUNT(*) FROM orders WHERE deleted_at IS NULL')];
foreach (rows('SELECT status, COUNT(*) n FROM orders WHERE deleted_at IS NULL GROUP BY status') as $r) $counts[$r['status']] = (int) $r['n'];
$counts['active'] = ($counts['received'] ?? 0) + ($counts['repair'] ?? 0) + ($counts['waiting'] ?? 0);
$counts['trash'] = (int) val('SELECT COUNT(*) FROM orders WHERE deleted_at IS NOT NULL');

// exact code match -> open the order straight away
if ($search !== '' && $total === 1 && strcasecmp($list[0]['code'], normalize_code($search)) === 0) back_to('orders', ['action' => 'view', 'id' => $list[0]['id']]);

admin_header(__('Заказы (трекинг)'),
    ($trash && $isAdmin && $counts['trash'] ? post_btn(aurl('orders', ['action' => 'empty_trash']), __('Очистить корзину'), 'trash', 'btn-ghost btn-danger', __('Удалить навсегда все заказы из корзины (:n)? Это нельзя отменить.', ['n' => $counts['trash']])) : '')
    . btn(aurl('orders', ['action' => 'new']), __('Новый заказ'), 'plus', 'btn-primary'),
    e($trash ? ($isAdmin ? __('Удалённые заказы. Их можно восстановить или удалить навсегда.') : __('Удалённые заказы. Их можно восстановить; навсегда удаляет только администратор.'))
        : __('Каждый заказ получает код отслеживания, по которому клиент видит статус ремонта на сайте.')));
?>
<div class="tabs">
  <?php
  $tabs = ['' => __('Все'), 'active' => __('В работе')] + status_options();
  foreach ($tabs as $k => $label): ?>
    <a href="<?= e(qs(['status' => $k ?: null, 'page' => null])) ?>" class="<?= $statusF === (string) $k ? 'on' : '' ?>"><?= e($label) ?> <b><?= $counts[$k] ?? 0 ?></b></a>
  <?php endforeach; ?>
  <a href="<?= e(qs(['status' => 'trash', 'page' => null])) ?>" class="tab-trash<?= $trash ? ' on' : '' ?>"><?= icon('trash') ?><?= e(__('Корзина')) ?> <b><?= $counts['trash'] ?></b></a>
</div>
<section class="card">
  <form class="filter-bar" method="get">
    <input type="hidden" name="section" value="orders">
    <?php if ($statusF): ?><input type="hidden" name="status" value="<?= e($statusF) ?>"><?php endif; ?>
    <label class="search-input"><?= icon('search') ?><input type="search" name="q" value="<?= e($search) ?>" placeholder="<?= e(__('Код, клиент, телефон, устройство…')) ?>"></label>
    <button class="btn btn-ghost" type="submit"><?= e(__('Найти')) ?></button>
    <?php if ($search !== ''): ?><a class="link" href="<?= e(qs(['q' => null, 'page' => null])) ?>"><?= e(__('Сбросить')) ?></a><?php endif; ?>
  </form>
  <?php if (!$list): ?>
    <?= $trash && $search === '' ? empty_state(__('Корзина пуста.'))
        : empty_state($search !== '' || $statusF ? __('Ничего не найдено.') : __('Заказов пока нет.'), btn(aurl('orders', ['action' => 'new']), __('Новый заказ'), 'plus', 'btn-primary btn-sm')) ?>
  <?php else: ?>
  <div class="table-wrap"><table class="table">
    <thead><tr>
      <th><?= e(__('Код')) ?></th><th><?= e(__('Клиент')) ?></th><th><?= e(__('Устройство')) ?></th>
      <th class="hide-md"><?= e(__('Проблема')) ?></th><th class="num"><?= e(__('Стоимость')) ?></th><th><?= e(__('Статус')) ?></th><th></th>
    </tr></thead>
    <tbody>
    <?php foreach ($list as $o): $view = aurl('orders', ['action' => 'view', 'id' => $o['id']]); ?>
      <tr data-href="<?= e($view) ?>">
        <td><a class="code" href="<?= e($view) ?>"><?= e($o['code']) ?></a><small><?= $trash ? e(__('удалён :d', ['d' => fmt_date($o['deleted_at'])])) : e(fmt_date($o['received_at'])) ?></small></td>
        <td><a href="<?= e(aurl('customers', ['action' => 'view', 'id' => $o['customer_id']])) ?>"><?= e($o['cname'] ?: '—') ?></a><small><?= e($o['cphone']) ?></small></td>
        <td><?= e(excerpt($o['device'], 40)) ?></td>
        <td class="hide-md muted"><?= e(excerpt($o['problem'], 60)) ?></td>
        <td class="num"><?= e(money($o['total_cost'])) ?></td>
        <td><?= status_badge($o['status']) ?></td>
        <td class="row-actions">
          <?php if ($trash): ?>
            <?= post_btn(aurl('orders', ['action' => 'restore', 'id' => $o['id']]), __('Восстановить'), 'restore', 'btn-ghost btn-sm btn-icon', '', ['tab' => 'trash']) ?>
            <?php if ($isAdmin): ?><?= post_btn(aurl('orders', ['action' => 'purge', 'id' => $o['id']]), __('Удалить навсегда'), 'trash', 'btn-ghost btn-sm btn-icon btn-danger', __('Удалить заказ :c навсегда, вместе с историей? Это нельзя отменить.', ['c' => $o['code']])) ?><?php endif; ?>
          <?php else: ?>
            <?= btn(aurl('orders', ['action' => 'edit', 'id' => $o['id']]), __('Изменить'), 'edit', 'btn-ghost btn-sm btn-icon') ?>
            <?= post_btn(aurl('orders', ['action' => 'delete', 'id' => $o['id']]), __('Удалить'), 'trash', 'btn-ghost btn-sm btn-icon btn-danger', __('Переместить заказ :c в корзину? Его можно будет восстановить.', ['c' => $o['code']]), ['tab' => $statusF]) ?>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?= pagination($p) ?>
  <?php endif; ?>
</section>
<?php admin_footer();
