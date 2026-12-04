<?php
/*
 * Images: every picture of the site in one place.
 * - uploads/…     pictures uploaded in the admin (here or in Slider / Partners / Settings); unused ones can be deleted
 * - assets/img/…  pictures that come with the site (moved from the old WordPress site); they cannot be deleted here
 * Under each picture: where it is used, and its address, copied with one click.
 */

require_once APP_DIR . '/site/helpers.php'; // SITE_DEFAULT_IMG, abs_url()

const MEDIA_EXT = 'jpe?g|png|webp|gif|ico';

function media_size(int $bytes): string
{
    if ($bytes >= 1048576) return rtrim(rtrim(number_format($bytes / 1048576, 1, ',', ''), '0'), ',') . ' ' . __('МБ');
    return max(1, (int) round($bytes / 1024)) . ' ' . __('КБ');
}

/* Pictures in a folder of public/ (with its subfolders): path, size, time. Newest first. */
function media_scan(string $base): array
{
    $root = PUBLIC_DIR . '/' . $base;
    if (!is_dir($root)) return [];
    $out = [];
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) {
        if (!$f->isFile() || !preg_match('~\.(' . MEDIA_EXT . ')$~i', $f->getFilename())) continue;
        $rel = $base . '/' . str_replace('\\', '/', substr($f->getPathname(), strlen($root) + 1));
        $out[] = ['path' => $rel, 'size' => (int) $f->getSize(), 'time' => (int) $f->getMTime()];
    }
    usort($out, fn($a, $b) => ($b['time'] <=> $a['time']) ?: strcmp($a['path'], $b['path']));
    return $out;
}

/* Where each picture is used: path => [place, …]. */
function media_usage(): array
{
    $use = [];
    $add = function (?string $path, string $place) use (&$use) {
        $path = ltrim(trim((string) $path), '/');
        if ($path !== '' && !preg_match('~^(https?:)?//~i', $path)) $use[$path][$place] = true;
    };
    $names = [
        'logo' => __('Логотип'), 'logo_light' => __('Логотип для тёмного фона'), 'favicon' => __('Иконка сайта'),
        'og_image' => __('Картинка для соцсетей'), 'about_img1' => __('Фото «О нас»'), 'about_img2' => __('Фото «О нас»'),
    ];
    $s = settings_all();
    foreach ($names as $k => $label) {
        $add(($s[$k] ?? '') !== '' ? $s[$k] : (SITE_DEFAULT_IMG[$k] ?? ''), __('Настройки') . ': ' . $label);
    }
    foreach (rows('SELECT image, title_az, title_en, title_ru, is_active FROM slides') as $r) {
        $t = trim(preg_replace('/\s+/u', ' ', strip_tags(preg_replace('~</?\d>|<br\s*/?>~', ' ', (string) ($r['title_' . admin_lang()] ?: $r['title_az'])))));
        $add($r['image'], __('Слайдер') . ($t !== '' ? ': ' . mb_strimwidth($t, 0, 40, '…') : '') . ($r['is_active'] ? '' : ' (' . __('скрыт') . ')'));
    }
    foreach (rows('SELECT logo, name, is_active FROM partners') as $r) {
        $add($r['logo'], __('Партнёры') . ': ' . $r['name'] . ($r['is_active'] ? '' : ' (' . __('скрыт') . ')'));
    }
    return array_map('array_keys', $use);
}

if (is_post() && $action === 'delete') {
    $path = (string) ($_POST['path'] ?? '');
    $full = PUBLIC_DIR . '/' . $path;
    if (!preg_match('~^uploads/[a-z0-9_-]+/[A-Za-z0-9._-]+\.(' . MEDIA_EXT . ')$~', $path) || !is_file($full)) flash('error', __('Такого фото уже нет.'));
    elseif (isset(media_usage()[$path])) flash('error', __('Это фото используется на сайте. Сначала уберите его оттуда, где оно стоит.'));
    elseif (@unlink($full)) flash('success', __('Фото удалено.'));
    else flash('error', __('Не удалось удалить файл. Проверьте права на папку uploads.'));
    back_to('media');
}

$many = max(1, min(20, (int) ini_get('max_file_uploads') ?: 20));
if (is_post() && $action === 'upload') {
    $f = $_FILES['files'] ?? null;
    $done = 0;
    $errors = [];
    if (is_array($f) && is_array($f['name'] ?? null)) {
        foreach (array_slice(array_keys($f['name']), 0, $many) as $i) {
            if (($f['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) continue;
            // upload_image() reads one file from $_FILES: hand it over under a temporary name
            $_FILES['_one'] = ['name' => $f['name'][$i], 'type' => $f['type'][$i] ?? '', 'tmp_name' => $f['tmp_name'][$i] ?? '', 'error' => $f['error'][$i], 'size' => $f['size'][$i] ?? 0];
            try {
                if (upload_image('_one', 'media')) $done++;
            } catch (RuntimeException $ex) {
                $errors[] = mb_strimwidth((string) $f['name'][$i], 0, 60, '…') . ': ' . $ex->getMessage();
            }
        }
    } elseif (($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        $errors[] = __('Файлы слишком большие для сервера: загрузите меньше фото за раз.');
    }
    if ($done) flash('success', __('Загружено фото: :n.', ['n' => $done]));
    foreach ($errors as $er) flash('error', $er);
    if (!$done && !$errors) flash('error', __('Выберите хотя бы одно фото.'));
    back_to('media');
}

$uploads = media_scan('uploads');
$builtin = media_scan('assets/img');
$use = media_usage();
$total = array_sum(array_column($uploads, 'size'));

$tile = function (array $f, bool $own) use ($use): string {
    $where = $use[$f['path']] ?? [];
    $url = media_url($f['path']);
    $full = abs_url(url($f['path']));
    $h = '<li class="media-item' . ($where ? '' : ' is-free') . '">'
        . '<a class="media-pic" href="' . e($url) . '" target="_blank" rel="noopener" title="' . e(__('Открыть фото в новой вкладке')) . '"><img src="' . e($url) . '" alt="" loading="lazy" decoding="async"></a>'
        . '<button type="button" class="media-path" data-copy-text="' . e($full) . '" title="' . e(__('Скопировать адрес фото')) . '">' . icon('copy') . '<span>' . e($f['path']) . '</span></button>'
        . '<p class="media-meta">' . e(media_size($f['size'])) . ' · '
        . ($where ? '<span title="' . e(implode("\n", $where)) . '">' . e(implode(', ', array_slice($where, 0, 2)) . (count($where) > 2 ? ' …' : '')) . '</span>' : '<span class="media-free">' . e(__('не используется')) . '</span>') . '</p>';
    if ($own && !$where) {
        $h .= '<form method="post" action="' . e(aurl('media', ['action' => 'delete'])) . '" data-confirm="' . e(__('Удалить это фото? Вернуть его будет нельзя.')) . '">' . csrf_field()
            . '<input type="hidden" name="path" value="' . e($f['path']) . '"><button type="submit" class="btn btn-ghost btn-sm btn-danger">' . icon('trash') . '<span>' . e(__('Удалить')) . '</span></button></form>';
    }
    return $h . '</li>';
};

admin_header(__('Изображения'), '', e(__('Все фото сайта: загрузка, где какое фото стоит, адрес для вставки.')));
?>
<div class="stack">
  <form method="post" enctype="multipart/form-data" action="<?= e(aurl('media', ['action' => 'upload'])) ?>" class="card form card-mid">
    <?= csrf_field() ?>
    <div class="card-head"><h2><?= e(__('Загрузить фото')) ?></h2></div>
    <div class="field">
      <label for="lib-files"><span><?= e(__('Фото с компьютера или телефона')) ?></span></label>
      <label class="drop" data-drop>
        <?= icon('upload') ?>
        <span data-drop-label><?= e(__('Выберите файлы или перетащите их сюда')) ?></span>
        <input id="lib-files" type="file" name="files[]" multiple required accept="image/jpeg,image/png,image/webp,image/gif" data-max-files="<?= $many ?>">
      </label>
      <small><?= e(__('JPG, PNG, WebP или GIF, до :n фото за раз, до 8 МБ каждое. Фото больше 2000 точек по длинной стороне уменьшаются.', ['n' => $many])) ?></small>
    </div>
    <div class="form-bar">
      <button class="btn btn-primary" type="submit"><?= icon('plus') ?><span><?= e(__('Загрузить')) ?></span></button>
    </div>
  </form>

  <section class="card">
    <div class="card-head">
      <h2><?= e(__('Загруженные фото (:n)', ['n' => count($uploads)])) ?></h2>
      <?php if ($uploads): ?><span class="muted"><?= e(media_size((int) $total)) ?></span><?php endif; ?>
    </div>
    <?php if (!$uploads): ?>
      <p class="muted"><?= e(__('Фото пока нет. Загрузите первое здесь — или добавьте фото в слайдер, партнёров или настройки: они тоже появятся в этом списке.')) ?></p>
    <?php else: ?>
      <p class="hint"><?= e(__('Нажмите на путь под фото — полный адрес скопируется. Фото, которое нигде не используется, можно удалить.')) ?></p>
      <ul class="media"><?php foreach ($uploads as $f) echo $tile($f, true); ?></ul>
    <?php endif; ?>
  </section>

  <?php if ($builtin): ?>
    <section class="card">
      <div class="card-head">
        <h2><?= e(__('Фото из комплекта сайта (:n)', ['n' => count($builtin)])) ?></h2>
        <span class="muted"><?= e(__('перенесены со старого сайта, удалить нельзя')) ?></span>
      </div>
      <ul class="media"><?php foreach ($builtin as $f) echo $tile($f, false); ?></ul>
    </section>
  <?php endif; ?>
</div>
<?php admin_footer();
