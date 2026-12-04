<?php
/*
 * Title area of the inner pages, with breadcrumbs.
 * $crumb — breadcrumb text, $title — heading HTML (escape with e() / rich()), $lead — text under it, $extra — HTML below
 */
$lead ??= '';
$extra ??= '';
?>
<section class="page-hero">
  <div class="container">
    <nav class="crumbs" aria-label="breadcrumb">
      <a href="<?= e(lurl('')) ?>"><?= ic('i-home') ?><?= e(t('nav.home')) ?></a><?= ic('i-chev', 'sep') ?><span aria-current="page"><?= e($crumb) ?></span>
    </nav>
    <h1><?= $title ?></h1>
    <?php if ($lead !== ''): ?><p class="lead"><?= e($lead) ?></p><?php endif; ?>
    <?= $extra ?>
  </div>
</section>
