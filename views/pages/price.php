<?php
/* Price request page (the same form also opens as a dialog on every page). */
$page['title'] = t('meta.price');
$page['desc'] = t('meta.priceDesc');
?>
<?= block('page-hero', ['crumb' => t('cta.price'), 'title' => rich(t('price.title2'), 'grad'), 'lead' => t('price.text')]) ?>

<section class="page-sec">
  <div class="container price-layout">
    <?= block('price-form') ?>
    <aside class="price-side">
      <div class="side-card reveal">
        <h3><?= e(t('price.direct')) ?></h3>
        <?= block('contact-list') ?>
      </div>
      <?= block('next-steps') ?>
    </aside>
  </div>
</section>
