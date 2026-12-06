<?php
/* Home page: slider, tracking, about, services, partners, call to action. */
$slides = site_slides();
if (!$slides) {
    // every slide is hidden in the admin: show one built from the site texts
    $slides = [[
        'image' => setting('about_img1', SITE_DEFAULT_IMG['about_img1']),
        'eyebrow_az' => t('hero.devices'), 'title_az' => t('about.slogan2'), 'text_az' => t('about.text'),
        'btn1_text_az' => t('cta.price'), 'btn1_url' => 'qiymet-sorgusu',
        'btn2_text_az' => t('cta.services'), 'btn2_url' => 'xidmetler',
    ]];
}
$first = media_url($slides[0]['image'] ?? '');
$prefix = strtoupper(setting('order_prefix', 'ALM-'));

$page['title'] = t('meta.title');
$page['desc'] = t('meta.desc1');
$page['image'] = (string) ($slides[0]['image'] ?? ''); // link preview: the first slide
$page['preload'] = $first;
$page['jsonld'] = [website_jsonld(), org_jsonld()];
?>
<section class="hero" id="slider" data-slider>
  <div class="container hero-grid">
    <div class="hero-text">
      <div class="slides-text">
        <?php foreach ($slides as $i => $s): ?>
          <div class="slide-t<?= $i === 0 ? ' is-active' : '' ?>"<?= $i ? ' aria-hidden="true"' : '' ?>>
            <?php if ($eb = loc($s, 'eyebrow')): ?><span class="eyebrow"><i></i><?= e($eb) ?></span><?php endif; ?>
            <?php $tag = $i === 0 ? 'h1' : 'h2'; ?>
            <<?= $tag ?> class="hero-title"><?= rich(loc($s, 'title'), 'grad') ?></<?= $tag ?>>
            <?php if ($tx = loc($s, 'text')): ?><p class="lead"><?= e($tx) ?></p><?php endif; ?>
            <div class="btns">
              <?php foreach ([1 => 'btn btn-primary', 2 => 'btn btn-ghost'] as $n => $cls):
                $label = loc($s, "btn{$n}_text");
                $raw = (string) ($s["btn{$n}_url"] ?? '');
                $href = site_href($raw);
                if ($label === '' || $href === '') continue;
                $wa = strtolower(trim($raw)) === 'whatsapp';
              ?>
                <a class="<?= $wa ? 'btn btn-wa' : $cls ?>" href="<?= e($href) ?>"<?= link_attrs($raw) ?>>
                  <?php if ($wa): ?><?= ic('i-wa', 'ico-fill') ?><?php endif; ?><?= e($label) ?><?php if ($n === 1 && !$wa): ?> <?= ic('i-arrow') ?><?php endif; ?>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if (count($slides) > 1): ?>
        <div class="hero-nav">
          <?php foreach ($slides as $i => $s): ?>
            <button type="button"<?= $i === 0 ? ' class="is-active"' : '' ?> aria-label="<?= e(sprintf('%02d', $i + 1) . (($eb = loc($s, 'eyebrow')) !== '' ? ' · ' . $eb : '')) ?>">
              <span class="bar"><i></i></span><span class="hn-t"><?= sprintf('%02d', $i + 1) ?> · <?= e(loc($s, 'eyebrow')) ?></span>
            </button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="hero-media">
      <div class="media-frame">
        <?php foreach ($slides as $i => $s): $img = media_url($s['image'] ?? '') ?: site_img('about_img1'); ?>
          <img class="slide-img<?= $i === 0 ? ' is-active' : '' ?>" <?= $i === 0 ? 'src="' . e($img) . '" fetchpriority="high"' : 'data-src="' . e($img) . '"' ?> alt="<?= e(loc($s, 'eyebrow')) ?>" width="600" height="528">
        <?php endforeach; ?>
      </div>
      <div class="track-card" aria-hidden="true">
        <div class="tc-head"><?= e(t('trk.code')) ?> <span class="tag tag-blue"><?= e(t('hero.sample')) ?></span></div>
        <div class="tc-code"><?= e($prefix) ?>248170</div>
        <div class="tc-dev"><?= e(t('hero.sampleDev')) ?></div>
        <div class="tc-steps">
          <div class="st ok"><b><?= ic('i-check') ?></b><?= e(t('st.received')) ?></div>
          <div class="ln ok"></div>
          <div class="st now"><b></b><?= e(t('st.repair')) ?></div>
          <div class="ln"></div>
          <div class="st"><b></b><?= e(t('st.delivered')) ?></div>
        </div>
      </div>
      <div class="mini-badge" aria-hidden="true">
        <span class="mb-ic"><?= ic('i-filecheck') ?></span>
        <span><?= e(t('hero.badge')) ?><small><?= e(t('hero.badgeSub')) ?></small></span>
      </div>
    </div>
  </div>
</section>

<?= block('track-box') ?>
<?= block('about') ?>
<?= block('services-grid', ['services' => site_services(true)]) ?>
<?= block('partners-marquee', ['partners' => site_partners()]) ?>
<?= block('cta') ?>
