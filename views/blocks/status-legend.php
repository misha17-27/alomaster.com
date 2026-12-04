<?php /* Colour legend of the order statuses. */ ?>
<div class="statuses">
  <span class="lbl"><?= e(t('trk.statuses')) ?></span>
  <?php foreach (ORDER_STATUSES as $s): ?><span style="<?= status_style($s) ?>"><i></i><?= e(t('st.' . $s)) ?></span><?php endforeach; ?>
</div>
