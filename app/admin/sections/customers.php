<?php
/* Customer base: every customer with all of their repairs grouped together. */

// autocomplete for the order form (JSON)
if ($action === 'search') {
    $term = trim((string) ($_GET['q'] ?? ''));
    if (mb_strlen($term) < 2) json_out(['items' => []]);
    $digits = preg_replace('/\D+/', '', $term);
    $params = [like($term)];
    $sql = "SELECT id, name, phone, email, lang, (SELECT COUNT(*) FROM orders o WHERE o.customer_id = customers.id AND o.deleted_at IS NULL) AS orders FROM customers WHERE name LIKE ? ESCAPE '!'";
    if (strlen($digits) >= 3) {
        $sql .= ' OR phone_norm LIKE ?';
        $params[] = '%' . (strlen($digits) >= 9 ? substr(normalize_phone($digits), -9) : $digits) . '%';
    }
    json_out(['items' => rows($sql . ' ORDER BY name LIMIT 8', $params)]);
}

if (is_post() && $action === 'save' && $id) {
    $name = str_cut(post('name'), 190);
    $phone = str_cut(post('phone'), 60);
    $email = str_cut(post('email'), 190);
    $lang = in_array(post('lang'), LANGS, true) ? post('lang') : 'az';
    if ($name === '' || normalize_phone($phone) === '') {
        flash('error', __('Укажите имя и телефон.'));
    } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error', __('Неверный e-mail клиента.'));
    } else {
        $dup = row('SELECT id, name FROM customers WHERE phone_norm = ? AND id <> ?', [normalize_phone($phone), $id]);
        if ($dup) {
            flash('error', __('Этот номер уже принадлежит клиенту «:n». Объедините карточки.', ['n' => $dup['name']]));
        } else {
            update('customers', ['name' => $name, 'phone' => $phone, 'phone_norm' => normalize_phone($phone), 'email' => $email, 'lang' => $lang,
                'note' => str_cut(post('note'), 5000), 'updated_at' => now()], $id);
            flash('success', __('Сохранено.'));
        }
    }
    back_to('customers', ['action' => 'view', 'id' => $id]);
}

// merge: move all orders of this customer to another one and delete this card
if (is_post() && $action === 'merge' && $id) {
    $target = (int) post('target');
    if ($target && $target !== $id && ($t = row('SELECT * FROM customers WHERE id = ?', [$target]))) {
        $self = row('SELECT * FROM customers WHERE id = ?', [$id]);
        // the e-mail moves over when the other card has none
        if (trim((string) $t['email']) === '' && trim((string) ($self['email'] ?? '')) !== '') {
            update('customers', ['email' => $self['email'], 'lang' => $self['lang'], 'updated_at' => now()], $target);
        }
        q('UPDATE orders SET customer_id = ? WHERE customer_id = ?', [$target, $id]);
        delete_row('customers', $id);
        flash('success', __('Карточки объединены.'));
        back_to('customers', ['action' => 'view', 'id' => $target]);
    }
    flash('error', __('Выберите клиента для объединения.'));
    back_to('customers', ['action' => 'view', 'id' => $id]);
}

if (is_post() && $action === 'delete' && $id) {
    if ((int) val('SELECT COUNT(*) FROM orders WHERE customer_id = ? AND deleted_at IS NULL', [$id])) {
        flash('error', __('У клиента есть заказы — сначала удалите их или объедините карточки.'));
        back_to('customers', ['action' => 'view', 'id' => $id]);
    }
    if ((int) val('SELECT COUNT(*) FROM orders WHERE customer_id = ?', [$id])) {
        flash('error', __('Заказы клиента лежат в корзине — удалите их оттуда навсегда или восстановите.'));
        back_to('customers', ['action' => 'view', 'id' => $id]);
    }
    delete_row('customers', $id);
    flash('success', __('Клиент удалён.'));
    back_to('customers');
}

if ($action === 'view' && $id) {
    $c = row('SELECT * FROM customers WHERE id = ?', [$id]);
    if (!$c) { flash('error', __('Клиент не найден.')); back_to('customers'); }
    $orders = rows('SELECT * FROM orders WHERE customer_id = ? AND deleted_at IS NULL ORDER BY id DESC', [$id]);
    $sum = array_sum(array_map(fn($o) => (float) $o['total_cost'], $orders));
    $others = rows('SELECT id, name, phone FROM customers WHERE id <> ? ORDER BY name LIMIT 500', [$id]);
    $wa = wa_link($c['phone'], 'Salam, ' . $c['name'] . '!');

    admin_header($c['name'] ?: __('Клиент'),
        btn(aurl('customers'), __('К списку'), 'back')
        . ($wa ? btn($wa, 'WhatsApp', 'wa', 'btn-wa', 'target="_blank" rel="noopener"') : '')
        . btn(aurl('orders', ['action' => 'new', 'customer' => $id]), __('Новый заказ для клиента'), 'plus', 'btn-primary'),
        e($c['phone']) . ($c['email'] ? ' · ' . e($c['email']) : '') . ' · ' . e(__('Заказов: :n', ['n' => count($orders)])) . ' · ' . e(__('Сумма: :s', ['s' => money((string) $sum)])));
    ?>
    <div class="grid-main">
      <section class="card">
        <div class="card-head"><h2><?= e(__('Все ремонты клиента')) ?></h2></div>
        <?php if (!$orders): ?>
          <?= empty_state(__('У клиента пока нет заказов.')) ?>
        <?php else: ?>
        <div class="table-wrap"><table class="table">
          <thead><tr><th><?= e(__('Код')) ?></th><th><?= e(__('Устройство')) ?></th><th class="hide-md"><?= e(__('Проблема')) ?></th><th class="num"><?= e(__('Стоимость')) ?></th><th><?= e(__('Статус')) ?></th></tr></thead>
          <tbody>
          <?php foreach ($orders as $o): $view = aurl('orders', ['action' => 'view', 'id' => $o['id']]); ?>
            <tr data-href="<?= e($view) ?>">
              <td><a class="code" href="<?= e($view) ?>"><?= e($o['code']) ?></a><small><?= e(fmt_date($o['received_at'])) ?></small></td>
              <td><?= e($o['device']) ?></td>
              <td class="hide-md muted"><?= e(excerpt($o['problem'], 70)) ?></td>
              <td class="num"><?= e(money($o['total_cost'])) ?></td>
              <td><?= status_badge($o['status']) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table></div>
        <?php endif; ?>
      </section>

      <div class="stack">
        <section class="card">
          <div class="card-head"><h2><?= e(__('Данные клиента')) ?></h2></div>
          <form method="post" action="<?= e(aurl('customers', ['action' => 'save', 'id' => $id])) ?>" class="form">
            <?= csrf_field() ?>
            <?= field_text('name', __('Имя'), $c['name'], ['required' => true]) ?>
            <?= field_text('phone', __('Телефон'), $c['phone'], ['required' => true, 'type' => 'tel']) ?>
            <?= field_text('email', 'E-mail', $c['email'] ?? '', ['type' => 'email', 'spellcheck' => 'false'], e(__('Сюда приходят письма о приёме устройства и о каждой смене статуса.'))) ?>
            <?= field_select('lang', __('Язык писем клиенту'), MAIL_LANGS, in_array($c['lang'] ?? '', LANGS, true) ? $c['lang'] : 'az') ?>
            <?= field_textarea('note', __('Заметка'), $c['note'], ['rows' => 3]) ?>
            <button class="btn btn-primary btn-block" type="submit"><?= icon('check') ?><span><?= e(__('Сохранить')) ?></span></button>
          </form>
        </section>
        <?php if ($others): ?>
        <section class="card">
          <div class="card-head"><h2><?= e(__('Объединить с другим клиентом')) ?></h2></div>
          <p class="hint"><?= e(__('Если один человек записан дважды: все заказы перейдут в выбранную карточку, а эта будет удалена.')) ?></p>
          <form method="post" action="<?= e(aurl('customers', ['action' => 'merge', 'id' => $id])) ?>" class="form" data-confirm="<?= e(__('Объединить карточки?')) ?>">
            <?= csrf_field() ?>
            <?php $opts = ['' => '—']; foreach ($others as $x) $opts[$x['id']] = $x['name'] . ' · ' . $x['phone']; ?>
            <?= field_select('target', __('Клиент'), $opts) ?>
            <button class="btn btn-ghost btn-block" type="submit"><?= e(__('Объединить')) ?></button>
          </form>
        </section>
        <?php endif; ?>
        <?php if (!$orders): ?>
          <?= post_btn(aurl('customers', ['action' => 'delete', 'id' => $id]), __('Удалить клиента'), 'trash', 'btn-ghost btn-danger btn-block', __('Удалить клиента?')) ?>
        <?php endif; ?>
      </div>
    </div>
    <?php
    admin_footer();
    return;
}

/* ---------- list ---------- */
$search = trim((string) ($_GET['q'] ?? ''));
$where = '';
$params = [];
if ($search !== '') {
    $where = "WHERE c.name LIKE ? ESCAPE '!' OR c.phone LIKE ? ESCAPE '!'";
    $params = [like($search), like($search)];
    $digits = preg_replace('/\D+/', '', $search);
    if (strlen($digits) >= 3) {
        $where .= ' OR c.phone_norm LIKE ?';
        $params[] = '%' . (strlen($digits) >= 9 ? substr(normalize_phone($digits), -9) : $digits) . '%';
    }
}
$total = (int) val("SELECT COUNT(*) FROM customers c $where", $params);
$p = paginate($total, 30);
$list = rows("SELECT c.*, COUNT(o.id) AS n, MAX(o.received_at) AS last_at, COALESCE(SUM(o.total_cost), 0) AS total
    FROM customers c LEFT JOIN orders o ON o.customer_id = c.id AND o.deleted_at IS NULL $where
    GROUP BY c.id, c.name, c.phone, c.phone_norm, c.note, c.email, c.lang, c.created_at, c.updated_at
    ORDER BY last_at DESC, c.id DESC LIMIT {$p['per']} OFFSET {$p['offset']}", $params);

admin_header(__('Клиенты'), btn(aurl('orders', ['action' => 'new']), __('Новый заказ'), 'plus', 'btn-primary'),
    e(__('Клиенты добавляются автоматически при создании заказа. Повторные ремонты собираются в одной карточке по номеру телефона.')));
?>
<section class="card">
  <form class="filter-bar" method="get">
    <input type="hidden" name="section" value="customers">
    <label class="search-input"><?= icon('search') ?><input type="search" name="q" value="<?= e($search) ?>" placeholder="<?= e(__('Имя или телефон…')) ?>"></label>
    <button class="btn btn-ghost" type="submit"><?= e(__('Найти')) ?></button>
    <?php if ($search !== ''): ?><a class="link" href="<?= e(aurl('customers')) ?>"><?= e(__('Сбросить')) ?></a><?php endif; ?>
  </form>
  <?php if (!$list): ?>
    <?= empty_state($search !== '' ? __('Ничего не найдено.') : __('Клиентов пока нет — они появятся вместе с первым заказом.')) ?>
  <?php else: ?>
  <div class="table-wrap"><table class="table">
    <thead><tr><th><?= e(__('Клиент')) ?></th><th><?= e(__('Телефон')) ?></th><th class="num"><?= e(__('Заказов')) ?></th><th class="hide-md"><?= e(__('Последний приём')) ?></th><th class="num"><?= e(__('Сумма')) ?></th></tr></thead>
    <tbody>
    <?php foreach ($list as $c): $view = aurl('customers', ['action' => 'view', 'id' => $c['id']]); ?>
      <tr data-href="<?= e($view) ?>">
        <td><a href="<?= e($view) ?>" class="person-sm"><span class="avatar"><?= e(mb_strtoupper(mb_substr($c['name'] ?: '?', 0, 1))) ?></span><b><?= e($c['name'] ?: '—') ?></b></a></td>
        <td><?= e($c['phone']) ?></td>
        <td class="num"><span class="pill"><?= (int) $c['n'] ?></span></td>
        <td class="hide-md"><?= e(fmt_date($c['last_at'])) ?></td>
        <td class="num"><?= e(money((string) $c['total'])) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?= pagination($p) ?>
  <?php endif; ?>
</section>
<?php admin_footer();
