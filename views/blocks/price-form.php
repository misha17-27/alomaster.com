<?php
/*
 * Price request form.
 * $variant — 'modal' (dialog on every page) or 'page' (inline: price and contact pages)
 * $title   — heading of the inline form (optional)
 */
$variant ??= 'page';
$title ??= '';
$modal = $variant === 'modal';
$status = '';
if (!$modal) {
    $GLOBALS['site_inline_form'] = true; // the result is shown here, not as a pop-up message
    $status = (string) ($_GET['sorgu'] ?? '');
}
$wa = site_wa();
?>
<form class="<?= $modal ? 'modal-in' : 'form-card' ?>" action="<?= e(url('api/price-request')) ?>" method="post" data-ajax-form<?= $modal ? '' : ' id="qiymet"' ?>>
  <?php if ($modal): ?>
    <div class="modal-head">
      <div>
        <h2 id="pmTitle"><?= e(t('cta.price')) ?></h2>
        <p><?= e(t('form.title1')) ?></p>
      </div>
      <button type="button" class="icon-btn" data-close aria-label="<?= e(t('form.close')) ?>"><?= ic('i-x') ?></button>
    </div>
  <?php else: ?>
    <div class="form-head">
      <h2><?= e($title !== '' ? $title : t('form.title2')) ?></h2>
      <p><?= e(t('form.sub2')) ?></p>
    </div>
  <?php endif; ?>
  <div class="form-alert" aria-live="polite">
    <?php if ($status === 'ok'): ?>
      <div class="alert alert-ok"><?= ic('i-ok') ?><span><?= e(t('form.ok')) ?></span></div>
    <?php elseif ($status === 'err'): ?>
      <div class="alert alert-err"><?= ic('i-alert') ?><span><?= e(t('form.err')) ?></span></div>
    <?php endif; ?>
  </div>
  <input type="hidden" name="lang" value="<?= e(current_lang()) ?>">
  <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
  <div class="fgrid">
    <label class="field"><?= e(t('form.device')) ?><input name="device" placeholder="<?= e(t('form.ph.dev1')) ?>" required maxlength="250" autocomplete="off"></label>
    <label class="field"><?= e(t('form.problem')) ?><input name="problem" placeholder="<?= e(t('form.ph.pr1')) ?>" required maxlength="500" autocomplete="off"></label>
    <label class="field"><?= e(t('form.name')) ?><input name="name" placeholder="<?= e(t('form.name')) ?>" required maxlength="190" autocomplete="name"></label>
    <label class="field"><?= e(t('form.phone')) ?><input name="phone" type="tel" inputmode="tel" placeholder="050 000 00 00" required maxlength="60" autocomplete="tel"></label>
    <label class="field full"><?= e(t('form.extra')) ?><textarea name="message" rows="3" maxlength="5000" placeholder="<?= e(t('form.ph.msg1')) ?>"></textarea></label>
  </div>
  <?php if (turnstile_keys()[0] !== ''): ?><div class="ts-box" data-ts></div><?php endif; ?>
  <div class="btns">
    <button class="btn btn-primary" type="submit"><span><?= e(t('form.send')) ?></span><?= ic('i-arrow') ?></button>
    <?php if ($wa): ?><a class="btn btn-wa" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= ic('i-wa', 'ico-fill') ?>WhatsApp</a><?php endif; ?>
  </div>
  <?php if (!$modal): ?><p class="privacy"><?= ic('i-badge') ?><?= e(t('form.privacy')) ?></p><?php endif; ?>
</form>
