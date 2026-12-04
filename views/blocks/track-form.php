<?php
/* Tracking code form: GET to the tracking page in the current language. $value — code to show, $large — big variant. */
$value ??= '';
$large ??= false;
?>
<form class="track-form<?= $large ? ' track-form-lg' : '' ?>" action="<?= e(lurl('izleme')) ?>" method="get" data-track-form>
  <label><?= ic('i-search') ?><input type="text" name="kod" value="<?= e($value) ?>" placeholder="<?= e(t('trk.ph')) ?>" aria-label="<?= e(t('trk.code')) ?>" autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="40"></label>
  <button class="btn btn-primary" type="submit"><?= e(t('trk.btn')) ?> <?= ic('i-arrow') ?></button>
</form>
