<?php
/* "About us" block. $full = true on the About page (longer statement as the heading). */
$full ??= false;
$name = setting('site_name', 'ALOMaster.com');
$features = [
    ['i-truck', 'about.f1', 'linear-gradient(135deg,#2052C9,#4CA9E4)'],
    ['i-filecheck', 'about.f2', 'linear-gradient(135deg,#0487CD,#4CA9E4)'],
    ['i-network', 'about.f3', 'linear-gradient(135deg,#5E9A16,#80BE2B)'],
];
?>
<section class="section about" id="haqqimizda">
  <div class="container about-grid">
    <div class="about-media reveal">
      <img class="am-1" src="<?= e(site_img('about_img1')) ?>" alt="<?= e(t('alt.hdd')) ?>"<?= $full ? ' fetchpriority="high"' : ' loading="lazy"' ?> width="560" height="504">
      <img class="am-2" src="<?= e(site_img('about_img2')) ?>" alt="<?= e(t('alt.paste')) ?>" loading="lazy" width="290" height="290">
      <div class="am-badge"><b><?= e(t('about.f3')) ?></b><?= e(t('about.f3short')) ?></div>
    </div>
    <div class="about-text reveal">
      <span class="kicker"><?= e(t('nav.about')) ?></span>
      <?php if ($full): ?>
        <h2 class="h2 h2-statement"><?= rich(t('about.statement'), 'grad') ?></h2>
        <p><?= e(t('about.text2')) ?></p>
      <?php else: ?>
        <h2 class="h2"><?= e(t('about.title')) ?></h2>
        <p><?= e(t('about.text')) ?></p>
      <?php endif; ?>
      <div class="callout">
        <div class="ic"><?= ic('i-scan') ?></div>
        <div>
          <h3><?= e(t('about.trackTitle')) ?></h3>
          <p><?= e(t('about.trackText')) ?></p>
        </div>
      </div>
    </div>
  </div>

  <div class="container">
    <h3 class="sub-h reveal"><?= e(t('about.convTitle')) ?></h3>
    <div class="feat-grid">
      <?php foreach ($features as [$icon, $k, $bg]): ?>
        <article class="feat reveal">
          <div class="ic" style="background:<?= $bg ?>"><?= ic($icon) ?></div>
          <h4><?= e(t($k)) ?></h4>
          <p><?= e(t($k . 'text')) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
    <div class="slogan reveal">
      <strong><?= e($name) ?> – <span><?= e(t('about.slogan')) ?></span></strong>
      <a class="btn btn-white btn-sm" href="<?= e(lurl('izleme')) ?>"><?= e(t('cta.track')) ?> <?= ic('i-arrow') ?></a>
    </div>
  </div>
</section>
