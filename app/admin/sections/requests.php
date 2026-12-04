<?php
/* Price requests sent from the website form. */

if (is_post() && $action === 'save' && $id) {
    $st = post('status');
    update('price_requests', [
        'status' => in_array($st, REQUEST_STATUSES, true) ? $st : 'new',
        'admin_note' => str_cut(post('admin_note'), 5000),
    ], $id);
    flash('success', __('Сохранено.'));
    back_to('requests', ['action' => 'view', 'id' => $id]);
}

if (is_post() && $action === 'delete' && $id) {
    delete_row('price_requests', $id);
    flash('success', __('Запрос удалён.'));
    back_to('requests');
}

if ($action === 'view' && $id) {
    $r = row('SELECT * FROM price_requests WHERE id = ?', [$id]);
    if (!$r) { flash('error', __('Запрос не найден.')); back_to('requests'); }
    if ($r['status'] === 'new') {
        q("UPDATE price_requests SET status = 'progress' WHERE id = ?", [$id]);
        $r['status'] = 'progress';
    }
    $greet = ['az' => 'Salam', 'en' => 'Hello', 'ru' => 'Здравствуйте'][$r['lang']] ?? 'Salam';
    $wa = wa_link($r['phone'], "$greet, {$r['name']}! ALOMaster.com — " . ($r['device'] ?: ''));
    $order = $r['order_id'] ? row('SELECT id, code FROM orders WHERE id = ?', [$r['order_id']]) : null;
    $known = row('SELECT id, name FROM customers WHERE phone_norm = ?', [normalize_phone($r['phone'])]);

    admin_header(__('Запрос цены №:n', ['n' => $id]),
        btn(aurl('requests'), __('К списку'), 'back')
        . ($wa ? btn($wa, __('Ответить в WhatsApp'), 'wa', 'btn-wa', 'target="_blank" rel="noopener"') : '')
        . ($order ? btn(aurl('orders', ['action' => 'view', 'id' => $order['id']]), __('Заказ :c', ['c' => $order['code']]), 'orders', 'btn-ghost')
                  : btn(aurl('orders', ['action' => 'new', 'from_request' => $id]), __('Создать заказ'), 'plus', 'btn-primary')),
        request_badge($r['status']) . ' <span class="muted">' . e(fmt_date($r['created_at'], true)) . ' · ' . strtoupper(e($r['lang'])) . '</span>');
    ?>
    <div class="grid-main">
      <section class="card">
        <div class="card-head"><h2><?= e(__('Заявка')) ?></h2></div>
        <dl class="details">
          <div><dt><?= e(__('Имя')) ?></dt><dd><b><?= e($r['name']) ?></b><?php if ($known): ?> · <a class="link" href="<?= e(aurl('customers', ['action' => 'view', 'id' => $known['id']])) ?>"><?= e(__('уже есть в базе')) ?></a><?php endif; ?></dd></div>
          <div><dt><?= e(__('Телефон')) ?></dt><dd><a href="<?= e(tel_href($r['phone'])) ?>"><?= e($r['phone']) ?></a></dd></div>
          <div class="full"><dt><?= e(__('Устройство')) ?></dt><dd><?= e($r['device'] ?: '—') ?></dd></div>
          <div class="full"><dt><?= e(__('Проблема')) ?></dt><dd><?= nl2br(e($r['problem'] ?: '—')) ?></dd></div>
          <div class="full"><dt><?= e(__('Сообщение')) ?></dt><dd><?= nl2br(e($r['message'] ?: '—')) ?></dd></div>
        </dl>
      </section>
      <div class="stack">
        <section class="card">
          <div class="card-head"><h2><?= e(__('Обработка')) ?></h2></div>
          <form method="post" action="<?= e(aurl('requests', ['action' => 'save', 'id' => $id])) ?>" class="form">
            <?= csrf_field() ?>
            <?php $o = []; foreach (request_statuses() as $k => [$l]) $o[$k] = $l; ?>
            <?= field_select('status', __('Статус'), $o, $r['status']) ?>
            <?= field_textarea('admin_note', __('Заметка (цена, договорённости)'), $r['admin_note'], ['rows' => 4]) ?>
            <button class="btn btn-primary btn-block" type="submit"><?= icon('check') ?><span><?= e(__('Сохранить')) ?></span></button>
          </form>
        </section>
        <?= post_btn(aurl('requests', ['action' => 'delete', 'id' => $id]), __('Удалить запрос'), 'trash', 'btn-ghost btn-danger btn-block', __('Удалить запрос?')) ?>
      </div>
    </div>
    <?php
    admin_footer();
    return;
}

/* ---------- list ---------- */
$statusF = (string) ($_GET['status'] ?? '');
$search = trim((string) ($_GET['q'] ?? ''));
$where = [];
$params = [];
if (in_array($statusF, REQUEST_STATUSES, true)) { $where[] = 'status = ?'; $params[] = $statusF; }
if ($search !== '') {
    $where[] = "(name LIKE ? ESCAPE '!' OR phone LIKE ? ESCAPE '!' OR device LIKE ? ESCAPE '!' OR problem LIKE ? ESCAPE '!')";
    array_push($params, like($search), like($search), like($search), like($search));
}
$sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$total = (int) val("SELECT COUNT(*) FROM price_requests $sqlWhere", $params);
$p = paginate($total, 25);
$list = rows("SELECT * FROM price_requests $sqlWhere ORDER BY id DESC LIMIT {$p['per']} OFFSET {$p['offset']}", $params);
$counts = ['' => (int) val('SELECT COUNT(*) FROM price_requests')];
foreach (rows('SELECT status, COUNT(*) n FROM price_requests GROUP BY status') as $r) $counts[$r['status']] = (int) $r['n'];

admin_header(__('Запросы цены'), '', e(__('Заявки из формы «Qiymət sorğusu» на сайте. Открытая заявка автоматически переходит в статус «В работе».')));
?>
<div class="tabs">
  <a href="<?= e(qs(['status' => null, 'page' => null])) ?>" class="<?= $statusF === '' ? 'on' : '' ?>"><?= e(__('Все')) ?> <b><?= $counts[''] ?></b></a>
  <?php foreach (request_statuses() as $k => [$label]): ?>
    <a href="<?= e(qs(['status' => $k, 'page' => null])) ?>" class="<?= $statusF === $k ? 'on' : '' ?>"><?= e($label) ?> <b><?= $counts[$k] ?? 0 ?></b></a>
  <?php endforeach; ?>
</div>
<section class="card">
  <form class="filter-bar" method="get">
    <input type="hidden" name="section" value="requests">
    <?php if ($statusF): ?><input type="hidden" name="status" value="<?= e($statusF) ?>"><?php endif; ?>
    <label class="search-input"><?= icon('search') ?><input type="search" name="q" value="<?= e($search) ?>" placeholder="<?= e(__('Имя, телефон, устройство…')) ?>"></label>
    <button class="btn btn-ghost" type="submit"><?= e(__('Найти')) ?></button>
  </form>
  <?php if (!$list): ?>
    <?= empty_state(__('Запросов нет.')) ?>
  <?php else: ?>
  <div class="table-wrap"><table class="table">
    <thead><tr><th><?= e(__('Дата')) ?></th><th><?= e(__('Клиент')) ?></th><th><?= e(__('Устройство')) ?></th><th class="hide-md"><?= e(__('Проблема')) ?></th><th><?= e(__('Статус')) ?></th></tr></thead>
    <tbody>
    <?php foreach ($list as $r): $view = aurl('requests', ['action' => 'view', 'id' => $r['id']]); ?>
      <tr data-href="<?= e($view) ?>" class="<?= $r['status'] === 'new' ? 'is-new' : '' ?>">
        <td><a href="<?= e($view) ?>"><?= e(fmt_date($r['created_at'], true)) ?></a><small>№<?= (int) $r['id'] ?> · <?= strtoupper(e($r['lang'])) ?></small></td>
        <td><b><?= e($r['name']) ?></b><small><?= e($r['phone']) ?></small></td>
        <td><?= e(excerpt($r['device'], 40) ?: '—') ?></td>
        <td class="hide-md muted"><?= e(excerpt($r['problem'], 70)) ?></td>
        <td><?= request_badge($r['status']) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?= pagination($p) ?>
  <?php endif; ?>
</section>
<?php admin_footer();
