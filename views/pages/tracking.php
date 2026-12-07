<?php
/* Order tracking: /izleme?kod=ALM-123456 */
$lang = current_lang();
$raw = is_string($_GET['kod'] ?? null) ? trim($_GET['kod']) : '';
$code = normalize_code($raw);
$order = null;
$error = '';
if ($raw !== '') {
    if ($code === '' || strlen($code) > 40) $error = t('trk.notfound');
    elseif (rate_limited('track', 30, 10)) $error = t('trk.limit');
    elseif (!($order = public_order($code, $lang))) $error = t('trk.notfound');
}
if ($error && !$order) http_response_code($error === t('trk.limit') ? 429 : 404);

$page['title'] = $order ? $order['code'] . ' — ' . t('meta.tracking') : t('meta.tracking');
$page['desc'] = t('meta.trackingDesc');
$page['noindex'] = $raw !== '';

$wa = site_wa();
$phone = setting('phone');
?>
<?= block('page-hero', [
    'crumb' => t('nav.tracking'),
    'title' => e(t('trk.title')),
    'lead' => t('trk.text'),
    'extra' => block('track-form', ['value' => $order ? $order['code'] : $raw, 'large' => true]) . block('status-legend'),
]) ?>

<?php if ($raw !== ''): ?>
<section class="page-sec">
  <div class="container">
    <?php if ($order):
      $st = $order['status'];
      // main flow: received -> repair (or waiting) -> delivered (or returned)
      $steps = [
          ['received', 'i-box'],
          [$st === 'waiting' ? 'waiting' : 'repair', $st === 'waiting' ? 'i-pause' : 'i-wrench'],
          [$st === 'returned' ? 'returned' : 'delivered', $st === 'returned' ? 'i-undo' : 'i-check'],
      ];
      $pos = ['received' => 0, 'repair' => 1, 'waiting' => 1, 'delivered' => 2, 'returned' => 2][$st] ?? 0;
      $final = in_array($st, ['delivered', 'returned'], true);
      // first date each status was set
      $dates = [];
      foreach ($order['history'] as $h) $dates[$h['status']] ??= $h['date'];
      if (!isset($dates['received']) && $order['received_at'] !== '—') $dates['received'] = $order['received_at'];
      $details = [
          ['i-calendar', t('trk.received'), $order['received_at']],
          ['i-box', t('trk.delivered'), $order['delivered_at']],
          ['i-wallet', t('trk.cost'), $order['total_cost']],
          ['i-user', t('trk.customer'), trim($order['customer'] . ($order['phone'] ? ' · ' . $order['phone'] : ''))],
      ];
      $texts = [
          ['i-msg', t('trk.problem'), $order['problem']],
          ['i-wrench', t('trk.services'), $order['services_done']],
          ['s-hw', t('trk.parts'), $order['parts_replaced']],
      ];
    ?>
      <div class="trk-wrap">
        <article class="trk-card reveal" style="<?= status_style($st) ?>">
          <div class="trk-head">
            <div>
              <small><?= e(t('trk.code')) ?></small>
              <div class="trk-code"><?= e($order['code']) ?></div>
              <?php if ($order['device'] !== ''): ?><div class="trk-dev"><?= e($order['device']) ?></div><?php endif; ?>
            </div>
            <span class="pill"><i></i><?= e($order['status_label']) ?></span>
          </div>

          <div class="trk-steps" aria-hidden="true">
            <?php foreach ($steps as $i => [$s, $icon]):
              $state = $i < $pos || ($final && $i === $pos) ? 'done' : ($i === $pos ? 'now' : '');
              if ($state === 'done' && $s === 'returned') $state = 'now';
            ?>
              <?php if ($i): ?><div class="trk-line<?= $i <= $pos ? ' done' : '' ?>"></div><?php endif; ?>
              <div class="trk-step <?= $state ?>" style="<?= status_style($s) ?>">
                <b><?= ic($state === 'done' ? 'i-check' : $icon) ?></b>
                <span><?= e(status_label($s, $lang)) ?></span>
                <?php if (!empty($dates[$s]) && $state !== ''): ?><small><?= e($dates[$s]) ?></small><?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="trk-body">
            <?php if ($st === 'waiting' && $order['wait_reason'] !== ''): ?>
              <div class="alert alert-warn"><?= ic('i-pause') ?><span><b><?= e(t('trk.reason')) ?>:</b> <?= e($order['wait_reason']) ?></span></div>
            <?php endif; ?>
            <dl class="trk-dl">
              <?php foreach ($details as [$icon, $label, $val]): if ($val === '' || $val === '—') continue; ?>
                <div><dt><?= ic($icon) ?><?= e($label) ?></dt><dd><?= e($val) ?></dd></div>
              <?php endforeach; ?>
              <?php foreach ($texts as [$icon, $label, $val]): if (trim($val) === '') continue; ?>
                <div class="wide"><dt><?= ic($icon) ?><?= e($label) ?></dt><dd><?= text_block($val) ?></dd></div>
              <?php endforeach; ?>
            </dl>
            <div class="trk-updated"><?= ic('i-clock') ?><?= e(t('trk.updated')) ?>: <?= e($order['updated_at']) ?></div>
          </div>
        </article>

        <div class="trk-grid2">
          <?php if ($order['history']): ?>
            <section class="trk-hist reveal">
              <h3><?= e(t('trk.history')) ?></h3>
              <ol class="timeline">
                <?php foreach (array_reverse($order['history']) as $h): ?>
                  <li style="<?= status_style($h['status']) ?>"><b><?= e($h['label']) ?></b><small><?= e($h['date']) ?></small></li>
                <?php endforeach; ?>
              </ol>
            </section>
          <?php endif; ?>
          <section class="trk-ask reveal">
            <h3><?= e(t('trk.ask')) ?></h3>
            <p><?= e(t('trk.askText')) ?></p>
            <div class="btns">
              <?php if ($wa): ?><a class="btn btn-wa" href="<?= e(site_wa(str_replace('{code}', $order['code'], t('trk.waMsg')))) ?>" target="_blank" rel="noopener"><?= ic('i-wa', 'ico-fill') ?><?= e(t('cta.wa')) ?></a><?php endif; ?>
              <?php if ($phone): ?><a class="btn btn-ghost" href="<?= e(site_tel()) ?>"><?= ic('i-phone') ?><?= e($phone) ?></a><?php endif; ?>
            </div>
          </section>
        </div>
      </div>

    <?php elseif ($error): ?>
      <div class="trk-wrap">
        <div class="trk-card trk-nf">
          <div class="nf-ic"><?= ic('i-alert') ?></div>
          <h2><?= e(t('trk.nfTitle')) ?><?= $code !== '' ? ': ' . e($code) : '' ?></h2>
          <p><?= e($error) ?></p>
          <div class="btns">
            <?php if ($wa): ?><a class="btn btn-wa" href="<?= e(site_wa(str_replace('{code}', $code, t('trk.waMsg')))) ?>" target="_blank" rel="noopener"><?= ic('i-wa', 'ico-fill') ?><?= e(t('cta.wa')) ?></a><?php endif; ?>
            <?php if ($phone): ?><a class="btn btn-ghost" href="<?= e(site_tel()) ?>"><?= ic('i-phone') ?><?= e($phone) ?></a><?php endif; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?= block('how') ?>
<?= block('cta', ['white' => false]) ?>
