<?php
/* Phone / WhatsApp / e-mail / hours list (price request page). */
$phone = setting('phone');
$email = setting('email');
$wa = site_wa();
?>
<ul class="clist">
  <?php if ($phone): ?>
    <li><span class="ci"><?= ic('i-phone') ?></span><span><small><?= e(t('price.phone')) ?></small><a href="<?= e(site_tel()) ?>"><?= e($phone) ?></a></span></li>
  <?php endif; ?>
  <?php if ($wa): ?>
    <li><span class="ci ci-wa"><?= ic('i-wa', 'ico-fill') ?></span><span><small>WhatsApp</small><a href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= e(t('cta.wa2')) ?></a></span></li>
  <?php endif; ?>
  <?php if ($email): ?>
    <li><span class="ci"><?= ic('i-mail') ?></span><span><small><?= e(t('price.email')) ?></small><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></span></li>
  <?php endif; ?>
  <li><span class="ci"><?= ic('i-clock') ?></span><span><small><?= e(t('price.hours')) ?></small><b><?= e(setting('hours', '11:00 – 22:00')) ?></b></span></li>
</ul>
