<?php /* Home page: tracking box that overlaps the slider. */ ?>
<section class="track" id="izleme">
  <div class="container">
    <div class="track-box reveal">
      <div class="track-info">
        <div class="ic"><?= ic('i-scan') ?></div>
        <div>
          <h2><?= e(t('trk.title')) ?></h2>
          <p><?= e(t('trk.text')) ?></p>
        </div>
      </div>
      <?= block('track-form') ?>
      <?= block('status-legend') ?>
    </div>
  </div>
</section>
