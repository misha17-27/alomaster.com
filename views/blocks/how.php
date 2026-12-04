<?php /* "How online tracking works" — 3 steps. */ ?>
<section class="section how">
  <div class="container">
    <div class="sec-head reveal">
      <div>
        <span class="kicker"><?= e(t('nav.tracking')) ?></span>
        <h2 class="h2"><?= e(t('pg.how')) ?></h2>
      </div>
    </div>
    <ol class="how-grid">
      <?php foreach ([['i-filecheck', 1], ['i-search', 2], ['i-scan', 3]] as [$icon, $n]): ?>
        <li class="how-step reveal">
          <span class="how-n"><?= $n ?></span>
          <span class="how-ic"><?= ic($icon) ?></span>
          <h3><?= e(t("pg.how{$n}t")) ?></h3>
          <p><?= e(t("pg.how{$n}")) ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
