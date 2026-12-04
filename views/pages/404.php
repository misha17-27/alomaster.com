<?php
/* Page not found. */
http_response_code(404);
$page['title'] = t('meta.404');
$page['desc'] = t('pg.404text');
$page['noindex'] = true;
?>
<section class="nf">
  <div class="container">
    <div class="nf-code grad">404</div>
    <h1><?= e(t('pg.404')) ?></h1>
    <p><?= e(t('pg.404text')) ?></p>
    <div class="btns">
      <a class="btn btn-primary" href="<?= e(lurl('')) ?>"><?= ic('i-home') ?><?= e(t('pg.toHome')) ?></a>
      <a class="btn btn-ghost" href="<?= e(lurl('xidmetler')) ?>"><?= e(t('cta.services')) ?></a>
    </div>
    <?= block('track-form') ?>
  </div>
</section>
