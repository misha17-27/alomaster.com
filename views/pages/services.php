<?php
/* Services: every service with its description and points. */
$services = site_services();
$wa = site_wa();

$page['title'] = t('meta.services');
$page['desc'] = t('meta.servicesDesc');
?>
<?= block('page-hero', ['crumb' => t('nav.services'), 'title' => e(t('svc.title')), 'lead' => t('pg.servicesLead')]) ?>

<section class="page-sec">
  <div class="container svc-layout">
    <aside class="svc-side" data-spy>
      <div class="svc-side-t"><?= e(t('svc.all')) ?></div>
      <nav aria-label="<?= e(t('nav.services')) ?>">
        <?php foreach ($services as $s): ?>
          <a href="#<?= e($s['slug']) ?>"><?= ic($s['icon'] ?: 's-diag') ?><span><?= e(loc($s, 'title')) ?></span></a>
        <?php endforeach; ?>
      </nav>
      <a class="btn btn-primary btn-sm" href="<?= e(lurl('qiymet-sorgusu')) ?>" data-open-price><?= e(t('cta.price')) ?></a>
    </aside>

    <div class="svc-list">
      <?php foreach ($services as $i => $s): $title = loc($s, 'title'); ?>
        <article class="svc-item reveal" id="<?= e($s['slug']) ?>">
          <div class="svc-item-head">
            <span class="ic"><?= ic($s['icon'] ?: 's-diag') ?></span>
            <div>
              <span class="num"><?= sprintf('%02d', $i + 1) ?></span>
              <h2><?= e($title) ?></h2>
            </div>
          </div>
          <?php if ($intro = loc($s, 'intro')): ?><p class="intro"><?= e($intro) ?></p><?php endif; ?>
          <?php if ($points = service_points(loc($s, 'body'))): ?>
            <ul class="svc-points">
              <?php foreach ($points as [$pt, $px]): ?>
                <?php if ($pt !== ''): ?>
                  <li><b><span class="ck"><?= ic('i-check') ?></span><?= e($pt) ?></b><p><?= e($px) ?></p></li>
                <?php else: ?>
                  <li class="plain"><span class="ck"><?= ic('i-check') ?></span><p><?= e($px) ?></p></li>
                <?php endif; ?>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
          <div class="svc-item-foot">
            <a class="btn btn-primary btn-sm" href="<?= e(lurl('qiymet-sorgusu')) ?>" data-open-price data-service="<?= e($title) ?>"><?= e(t('pg.svcAsk')) ?> <?= ic('i-arrow') ?></a>
            <?php if ($wa): ?>
              <a class="btn btn-ghost btn-sm" href="<?= e(site_wa(setting('wa_text_' . current_lang(), setting('wa_text_az')) . ' ' . $title)) ?>" target="_blank" rel="noopener"><?= ic('i-wa', 'ico-fill') ?>WhatsApp</a>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?= block('cta', ['white' => false]) ?>
