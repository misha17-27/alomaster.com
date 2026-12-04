<?php /* Home page: service titles grid + price request card. $services — rows from site_services(). */ ?>
<section class="section" id="xidmetler">
  <div class="container">
    <div class="sec-head reveal">
      <div>
        <span class="kicker"><?= e(t('nav.services')) ?></span>
        <h2 class="h2"><?= e(t('svc.title')) ?></h2>
      </div>
      <a class="btn btn-ghost" href="<?= e(lurl('xidmetler')) ?>"><?= e(t('svc.all')) ?> <?= ic('i-arrow') ?></a>
    </div>
    <div class="svc-grid">
      <?php foreach ($services as $i => $s): ?>
        <a class="svc reveal" href="<?= e(lurl('xidmetler#' . $s['slug'])) ?>">
          <div class="svc-top"><span class="ic"><?= ic($s['icon'] ?: 's-diag') ?></span><span class="num"><?= sprintf('%02d', $i + 1) ?></span></div>
          <h3><?= e(loc($s, 'title')) ?></h3>
          <?= ic('i-arrow', 'arr') ?>
        </a>
      <?php endforeach; ?>
      <a class="svc svc-cta reveal" href="<?= e(lurl('qiymet-sorgusu')) ?>" data-open-price>
        <div class="svc-top"><span class="ic"><?= ic('i-filecheck') ?></span></div>
        <h3><?= e(t('svc.ctaTitle')) ?></h3>
        <p><?= e(t('svc.ctaText')) ?></p>
        <?= ic('i-arrow', 'arr') ?>
      </a>
    </div>
  </div>
</section>
