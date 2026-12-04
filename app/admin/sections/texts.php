<?php
/* Site texts in three languages, grouped by page block. */
require_once ROOT . '/database/seed.php';

$groups = text_groups();
$gi = ['ru' => 0, 'az' => 1, 'en' => 2][admin_lang()] ?? 0; // index of the group name in text_groups()

if (is_post() && $action === 'save') {
    $n = 0;
    foreach ((array) ($_POST['t'] ?? []) as $tid => $vals) {
        if (!is_array($vals)) continue;
        $data = [];
        foreach (LANGS as $l) $data[$l] = str_cut((string) ($vals[$l] ?? ''), 20000);
        update('texts', $data, (int) $tid);
        $n++;
    }
    flash('success', __('Сохранено текстов: :n.', ['n' => $n]));
    redirect(qs(['action' => null]));
}

if (is_post() && $action === 'reset' && $id) {
    $t = row('SELECT * FROM texts WHERE id = ?', [$id]);
    $orig = $t ? (seed_texts()[$t['tkey']] ?? null) : null;
    if ($orig) {
        update('texts', ['az' => $orig[0], 'en' => $orig[1], 'ru' => $orig[2]], $id);
        flash('success', __('Текст восстановлен.'));
    }
    redirect('index.php?section=texts&grp=' . rawurlencode($t['grp'] ?? ''));
}

$search = trim((string) ($_GET['q'] ?? ''));
$counts = [];
foreach (rows('SELECT grp, COUNT(*) n FROM texts GROUP BY grp') as $r) $counts[$r['grp']] = (int) $r['n'];
$grp = (string) ($_GET['grp'] ?? '');
if ($search === '' && !isset($counts[$grp])) $grp = (string) array_key_first(array_intersect_key($groups, $counts) ?: $counts);

if ($search !== '') {
    $lk = like($search);
    $list = rows("SELECT * FROM texts WHERE tkey LIKE ? ESCAPE '!' OR az LIKE ? ESCAPE '!' OR en LIKE ? ESCAPE '!' OR ru LIKE ? ESCAPE '!' ORDER BY grp, sort", [$lk, $lk, $lk, $lk]);
} else {
    $list = rows('SELECT * FROM texts WHERE grp = ? ORDER BY sort, id', [$grp]);
}

admin_header(__('Тексты сайта'), '', e(__('Все надписи сайта на трёх языках. Если перевод пустой, на сайте показывается азербайджанский текст.')));
?>
<div class="texts-layout">
  <aside class="card texts-nav">
    <form method="get" class="search-input search-sm">
      <input type="hidden" name="section" value="texts">
      <?= icon('search') ?><input type="search" name="q" value="<?= e($search) ?>" placeholder="<?= e(__('Поиск по текстам…')) ?>">
    </form>
    <nav>
      <?php foreach ($groups + array_diff_key($counts, $groups) as $key => $label): if (empty($counts[$key])) continue; ?>
        <a href="<?= e(aurl('texts', ['grp' => $key])) ?>" class="<?= $search === '' && $grp === $key ? 'on' : '' ?>">
          <span><?= e(is_array($label) ? $label[$gi] : $key) ?></span><b><?= $counts[$key] ?></b>
        </a>
      <?php endforeach; ?>
    </nav>
  </aside>

  <form method="post" action="<?= e(qs(['action' => 'save'])) ?>" class="card texts-main" data-dirty>
    <?= csrf_field() ?>
    <div class="card-head">
      <h2><?= e($search !== '' ? __('Результаты поиска: «:q»', ['q' => $search]) : (is_array($groups[$grp] ?? null) ? $groups[$grp][$gi] : $grp)) ?></h2>
      <?= lang_tabs() ?>
    </div>
    <p class="hint"><?= e(__('<1>текст</1> — выделенная цветом часть, <br> — перенос строки. Ключ (серым) нужен разработчику, его менять нельзя.')) ?></p>
    <?php if (!$list): ?>
      <?= empty_state(__('Ничего не найдено.')) ?>
    <?php else: ?>
      <div class="text-list">
        <?php foreach ($list as $t): $long = max(mb_strlen((string) $t['az']), mb_strlen((string) $t['ru'])) > 70; ?>
          <div class="text-item">
            <div class="text-key">
              <code><?= e($t['tkey']) ?></code>
              <?php if (isset(seed_texts()[$t['tkey']])): ?>
                <button type="submit" form="reset-<?= (int) $t['id'] ?>" class="link-btn" title="<?= e(__('Вернуть исходный текст')) ?>">↺</button>
              <?php endif; ?>
            </div>
            <?php foreach (LANGS as $i => $l): ?>
              <div class="ml-pane" data-lang="<?= $l ?>"<?= $i ? ' hidden' : '' ?>>
                <?php if ($long): ?>
                  <textarea name="t[<?= (int) $t['id'] ?>][<?= $l ?>]" rows="3" data-autosize placeholder="<?= e($l !== 'az' ? $t['az'] : '') ?>"><?= e($t[$l]) ?></textarea>
                <?php else: ?>
                  <input type="text" name="t[<?= (int) $t['id'] ?>][<?= $l ?>]" value="<?= e($t[$l]) ?>" placeholder="<?= e($l !== 'az' ? $t['az'] : '') ?>">
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="form-bar form-bar-sticky">
        <button class="btn btn-primary" type="submit"><?= icon('check') ?><span><?= e(__('Сохранить')) ?></span></button>
      </div>
    <?php endif; ?>
  </form>
</div>
<?php foreach ($list as $t): if (!isset(seed_texts()[$t['tkey']])) continue; ?>
  <form method="post" id="reset-<?= (int) $t['id'] ?>" action="<?= e(aurl('texts', ['action' => 'reset', 'id' => $t['id']])) ?>" data-confirm="<?= e(__('Вернуть исходный текст на всех языках?')) ?>" hidden><?= csrf_field() ?></form>
<?php endforeach; ?>
<?php admin_footer();
