<?php
/* Partners: all partner logos. */
$partners = site_partners();

$page['title'] = t('meta.partners');
$page['desc'] = t('meta.partnersDesc');
?>
<?= block('page-hero', ['crumb' => t('nav.partners'), 'title' => e(t('prt.title2')), 'lead' => t('pg.partnersLead')]) ?>

<section class="page-sec">
  <div class="container">
    <div class="prt-grid">
      <?php foreach ($partners as $p):
        $link = safe_link($p['url']);
        $tag = $link ? 'a' : 'div';
      ?>
        <<?= $tag ?> class="prt-card reveal"<?= $link ? ' href="' . e($link) . '" target="_blank" rel="noopener" title="' . e(t('pg.visit')) . '"' : '' ?>>
          <span class="prt-logo"><img src="<?= e(media_url($p['logo'])) ?>" alt="<?= e($p['name']) ?>" loading="lazy" width="300" height="180"></span>
          <span class="prt-name"><?= e($p['name']) ?><?= $link ? ic('i-ext') : '' ?></span>
        </<?= $tag ?>>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?= block('cta', ['title' => t('pg.partnersCta'), 'text' => t('pg.partnersCtaText'), 'white' => false]) ?>
