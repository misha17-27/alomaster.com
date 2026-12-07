<?php
/* Dashboard: key numbers, latest orders and price requests. */
$counts = [];
foreach (rows('SELECT status, COUNT(*) n FROM orders WHERE deleted_at IS NULL GROUP BY status') as $r) $counts[$r['status']] = (int) $r['n'];
$inWork = ($counts['received'] ?? 0) + ($counts['repair'] ?? 0) + ($counts['waiting'] ?? 0);
$monthStart = date('Y-m-01');
$deliveredMonth = (int) val("SELECT COUNT(*) FROM orders WHERE status = 'delivered' AND delivered_at >= ? AND deleted_at IS NULL", [$monthStart]);
$revenueMonth = (float) val("SELECT COALESCE(SUM(total_cost), 0) FROM orders WHERE status = 'delivered' AND delivered_at >= ? AND deleted_at IS NULL", [$monthStart]);
$newReq = (int) val("SELECT COUNT(*) FROM price_requests WHERE status = 'new'");
$customers = (int) val('SELECT COUNT(*) FROM customers');

$latest = rows('SELECT o.*, c.name AS cname, c.phone AS cphone FROM orders o LEFT JOIN customers c ON c.id = o.customer_id WHERE o.deleted_at IS NULL ORDER BY o.id DESC LIMIT 8');
$requests = rows('SELECT * FROM price_requests ORDER BY id DESC LIMIT 6');

admin_header(__('Панель'), btn(aurl('orders', ['action' => 'new']), __('Новый заказ'), 'plus', 'btn-primary'),
    e(__('Добро пожаловать, :n!', ['n' => current_admin()['name'] ?: current_admin()['email']])));
?>
<div class="stats">
  <a class="stat" href="<?= e(aurl('orders', ['status' => 'active'])) ?>">
    <span class="stat-ic ic-amber"><?= icon('orders') ?></span>
    <span class="stat-n"><?= $inWork ?></span><span class="stat-l"><?= e(__('Заказов в работе')) ?></span>
  </a>
  <a class="stat" href="<?= e(aurl('orders', ['status' => 'delivered'])) ?>">
    <span class="stat-ic ic-green"><?= icon('check') ?></span>
    <span class="stat-n"><?= $deliveredMonth ?></span><span class="stat-l"><?= e(__('Выдано в этом месяце')) ?> · <?= e(money((string) $revenueMonth)) ?></span>
  </a>
  <a class="stat" href="<?= e(aurl('requests', ['status' => 'new'])) ?>">
    <span class="stat-ic ic-sky"><?= icon('requests') ?></span>
    <span class="stat-n"><?= $newReq ?></span><span class="stat-l"><?= e(__('Новых запросов цены')) ?></span>
  </a>
  <a class="stat" href="<?= e(aurl('customers')) ?>">
    <span class="stat-ic ic-blue"><?= icon('customers') ?></span>
    <span class="stat-n"><?= $customers ?></span><span class="stat-l"><?= e(__('Клиентов в базе')) ?></span>
  </a>
</div>

<div class="status-strip card">
  <?php foreach (order_statuses() as $key => $st): ?>
    <a href="<?= e(aurl('orders', ['status' => $key])) ?>" class="ss-item">
      <?= status_badge($key) ?><b><?= $counts[$key] ?? 0 ?></b>
    </a>
  <?php endforeach; ?>
</div>

<div class="grid-2">
  <section class="card">
    <div class="card-head"><h2><?= e(__('Последние заказы')) ?></h2><a href="<?= e(aurl('orders')) ?>" class="link"><?= e(__('Все заказы')) ?> →</a></div>
    <?php if (!$latest): ?>
      <?= empty_state(__('Заказов пока нет. Создайте первый — клиент получит код отслеживания.'), btn(aurl('orders', ['action' => 'new']), __('Новый заказ'), 'plus', 'btn-primary btn-sm')) ?>
    <?php else: ?>
    <div class="table-wrap"><table class="table">
      <thead><tr><th><?= e(__('Код')) ?></th><th><?= e(__('Клиент')) ?></th><th><?= e(__('Устройство')) ?></th><th><?= e(__('Статус')) ?></th></tr></thead>
      <tbody>
      <?php foreach ($latest as $o): ?>
        <tr data-href="<?= e(aurl('orders', ['action' => 'view', 'id' => $o['id']])) ?>">
          <td><a class="code" href="<?= e(aurl('orders', ['action' => 'view', 'id' => $o['id']])) ?>"><?= e($o['code']) ?></a><small><?= e(fmt_date($o['received_at'])) ?></small></td>
          <td><?= e($o['cname'] ?: '—') ?><small><?= e($o['cphone']) ?></small></td>
          <td><?= e(excerpt($o['device'], 40)) ?></td>
          <td><?= status_badge($o['status']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php endif; ?>
  </section>

  <section class="card">
    <div class="card-head"><h2><?= e(__('Запросы цены')) ?></h2><a href="<?= e(aurl('requests')) ?>" class="link"><?= e(__('Все запросы')) ?> →</a></div>
    <?php if (!$requests): ?>
      <?= empty_state(__('Запросов пока нет. Они появятся здесь, когда клиенты заполнят форму на сайте.')) ?>
    <?php else: ?>
    <ul class="feed">
      <?php foreach ($requests as $r): ?>
        <li>
          <a href="<?= e(aurl('requests', ['action' => 'view', 'id' => $r['id']])) ?>">
            <span class="feed-top"><b><?= e($r['name']) ?></b><?= request_badge($r['status']) ?></span>
            <span class="feed-text"><?= e($r['device'] ? $r['device'] . ' — ' : '') ?><?= e(excerpt($r['problem'], 70)) ?></span>
            <small><?= e(fmt_date($r['created_at'], true)) ?> · <?= e($r['phone']) ?></small>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </section>
</div>
<?php admin_footer();
