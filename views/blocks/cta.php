<?php
/* Dark call-to-action box (price request, WhatsApp, phone). $title, $text — optional; $white — white section background. */
$title ??= t('cta.title');
$text ??= t('cta.text');
$white ??= true;
$phone = setting('phone');
$wa = site_wa();
?>
<section class="cta<?= $white ? '' : ' cta-bg' ?>">
  <div class="container">
    <div class="cta-box reveal">
      <div>
        <h2><?= e($title) ?></h2>
        <p><?= e($text) ?></p>
      </div>
      <div class="cta-actions">
        <a class="btn btn-white" href="<?= e(lurl('qiymet-sorgusu')) ?>" data-open-price><?= e(t('cta.send')) ?> <?= ic('i-arrow') ?></a>
        <?php if ($wa): ?><a class="btn btn-wa" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= ic('i-wa', 'ico-fill') ?><?= e(t('cta.wa')) ?></a><?php endif; ?>
        <?php if ($phone): ?>
          <a class="phone" href="<?= e(site_tel()) ?>"><?= ic('i-phone') ?><span><small><?= e(t('cta.callHours')) ?></small><b><?= e($phone) ?></b></span></a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
