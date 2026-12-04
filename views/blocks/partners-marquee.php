<?php
/* Scrolling partner logos. $partners — rows from site_partners(); nothing is shown when the list is empty. */
if (!$partners) return;
?>
<section class="partners" id="emekdaslar">
  <div class="container">
    <div class="sec-head reveal">
      <div>
        <span class="kicker"><?= e(t('nav.partners')) ?></span>
        <h2 class="h2"><?= e(t('prt.title1')) ?></h2>
      </div>
      <a class="btn btn-ghost" href="<?= e(lurl('emekdaslar')) ?>"><?= e(t('prt.all')) ?> <?= ic('i-arrow') ?></a>
    </div>
  </div>
  <div class="marquee reveal">
    <div class="marquee-track" data-marquee>
      <?php foreach ($partners as $p): ?>
        <a class="logo-tile" href="<?= e(lurl('emekdaslar')) ?>" title="<?= e($p['name']) ?>"><img src="<?= e(media_url($p['logo'])) ?>" alt="<?= e($p['name']) ?>" loading="lazy" width="200" height="120"></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
