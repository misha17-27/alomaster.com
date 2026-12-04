<?php
/*
 * Pages: every page of the site with its address, its own texts (grouped by block, three languages)
 * and the title / description for search engines.
 * Texts live in the "texts" table (the same rows as in "Site texts"); SEO is the page's meta.* text pair.
 * An emptied field gets the original text back.
 */
require_once ROOT . '/database/seed.php';

/* Text groups shared by several pages */
const PG_TRACK_BOX = ['trk.title', 'trk.text', 'trk.code', 'trk.ph', 'trk.btn', 'trk.statuses'];
const PG_STATUSES = ['st.received', 'st.repair', 'st.waiting', 'st.returned', 'st.delivered'];
const PG_ABOUT = ['about.trackTitle', 'about.trackText', 'about.convTitle', 'about.f1', 'about.f1text', 'about.f2', 'about.f2text',
    'about.f3', 'about.f3text', 'about.f3short', 'about.slogan', 'cta.track', 'alt.hdd', 'alt.paste'];
const PG_SERVICES = ['svc.title', 'svc.ctaTitle', 'svc.ctaText', 'svc.all'];
const PG_PARTNERS = ['prt.title1', 'prt.all'];
const PG_CTA = ['cta.title', 'cta.text', 'cta.send', 'cta.wa', 'cta.callHours'];
const PG_HOW = ['pg.how', 'pg.how1t', 'pg.how1', 'pg.how2t', 'pg.how2', 'pg.how3t', 'pg.how3'];
const PG_NEXT = ['pg.next', 'pg.next1', 'pg.next2', 'pg.next3'];
const PG_FORM = ['form.device', 'form.ph.dev1', 'form.problem', 'form.ph.pr1', 'form.name', 'form.phone', 'form.extra', 'form.ph.msg1',
    'form.send', 'form.ok', 'form.err', 'form.limit', 'form.captcha', 'pg.sending', 'pg.netErr'];

/*
 * id => path (null: shown on every page), title, seo [title key, description key] or null,
 * blocks [[block title, [text keys]]], more [[admin section, label]] — other places where this page is filled.
 */
const ADMIN_PAGES = [
    'home' => ['path' => '', 'title' => 'Главная', 'seo' => ['meta.title', 'meta.desc1'], 'blocks' => [
        ['Первый экран: карточка заказа и значок', ['hero.sample', 'hero.sampleDev', 'hero.badge', 'hero.badgeSub']],
        ['Отследить заказ', [...PG_TRACK_BOX, ...PG_STATUSES]],
        ['О нас', ['about.title', 'about.text', ...PG_ABOUT]],
        ['Услуги', PG_SERVICES],
        ['Партнёры', PG_PARTNERS],
        ['Призыв внизу страницы', PG_CTA],
    ], 'more' => [['slides', 'Слайдер: заголовки, тексты и кнопки первого экрана'], ['services', 'Услуги'], ['partners', 'Партнёры'], ['settings#brand', 'Фото блока «О нас»']]],
    'about' => ['path' => 'haqqimizda', 'title' => 'О нас', 'seo' => ['meta.about', 'meta.aboutDesc'], 'blocks' => [
        ['Заголовок страницы', ['about.title', 'about.slogan2']],
        ['О компании', ['about.statement', 'about.text2', ...PG_ABOUT]],
        ['Как работает онлайн-отслеживание', PG_HOW],
        ['Партнёры', PG_PARTNERS],
        ['Призыв внизу страницы', PG_CTA],
    ], 'more' => [['settings#brand', 'Фото блока «О нас»'], ['partners', 'Партнёры']]],
    'services' => ['path' => 'xidmetler', 'title' => 'Услуги', 'seo' => ['meta.services', 'meta.servicesDesc'], 'blocks' => [
        ['Заголовок страницы', ['svc.title', 'pg.servicesLead']],
        ['Список услуг', ['svc.all', 'pg.svcAsk']],
        ['Призыв внизу страницы', PG_CTA],
    ], 'more' => [['services', 'Услуги: названия, описания и значки']]],
    'tracking' => ['path' => 'izleme', 'title' => 'Отслеживание заказа', 'seo' => ['meta.tracking', 'meta.trackingDesc'], 'blocks' => [
        ['Заголовок и поиск по коду', PG_TRACK_BOX],
        ['Статусы заказа', PG_STATUSES],
        ['Найденный заказ', ['trk.received', 'trk.delivered', 'trk.cost', 'trk.customer', 'trk.problem', 'trk.services', 'trk.parts', 'trk.reason',
            'trk.updated', 'trk.history', 'trk.ask', 'trk.askText', 'trk.waMsg']],
        ['Заказ не найден', ['trk.nfTitle', 'trk.notfound', 'trk.limit']],
        ['Как работает онлайн-отслеживание', PG_HOW],
        ['Призыв внизу страницы', PG_CTA],
    ], 'more' => [['orders', 'Заказы (трекинг)']]],
    'partners' => ['path' => 'emekdaslar', 'title' => 'Партнёры', 'seo' => ['meta.partners', 'meta.partnersDesc'], 'blocks' => [
        ['Заголовок страницы', ['prt.title2', 'pg.partnersLead', 'pg.visit']],
        ['Призыв внизу страницы', ['pg.partnersCta', 'pg.partnersCtaText', 'cta.send', 'cta.wa', 'cta.callHours']],
    ], 'more' => [['partners', 'Партнёры: логотипы и ссылки']]],
    'price' => ['path' => 'qiymet-sorgusu', 'title' => 'Запрос цены', 'seo' => ['meta.price', 'meta.priceDesc'], 'blocks' => [
        ['Заголовок страницы', ['price.title2', 'price.text']],
        ['Форма', ['form.title2', 'form.sub2', ...PG_FORM, 'form.privacy']],
        ['Связаться напрямую', ['price.direct', 'price.phone', 'price.email', 'price.hours', 'cta.wa2']],
        ['Что дальше', PG_NEXT],
    ], 'more' => [['requests', 'Запросы цены'], ['settings', 'Телефон, e-mail и часы работы']]],
    'contact' => ['path' => 'elaqe', 'title' => 'Контакты', 'seo' => ['meta.contact', 'meta.contactDesc'], 'blocks' => [
        ['Заголовок страницы', ['pg.contactTitle', 'pg.contactLead']],
        ['Карточки контактов', ['price.phone', 'cta.call', 'pg.waFast', 'cta.wa', 'price.email', 'price.hours', 'pg.address']],
        ['Форма', ['pg.writeUs', 'form.sub2', ...PG_FORM, 'form.privacy']],
        ['Что дальше', PG_NEXT],
        ['Соцсети', ['pg.social']],
    ], 'more' => [['settings', 'Телефон, адрес, карта'], ['settings#social', 'Ссылки на соцсети']]],
    'common' => ['path' => null, 'title' => 'Общие надписи', 'seo' => null, 'blocks' => [
        ['Верхняя полоса', ['top.hours', 'top.track']],
        ['Меню', ['nav.home', 'nav.about', 'nav.services', 'nav.tracking2', 'nav.partners', 'nav.contact', 'nav.menu', 'nav.lang', 'cta.price', 'cta.call']],
        ['Подвал', ['ft.desc', 'nav.tracking', 'svc.all', 'cta.wa2', 'ft.copy', 'ft.repair']],
        ['Окно «Запрос цены» (кнопка в меню)', ['form.title1', ...PG_FORM, 'form.close']],
        ['Страница «не найдено» (адреса нет на сайте)', ['meta.404', 'pg.404', 'pg.404text', 'pg.toHome', 'cta.services']],
    ], 'more' => [['texts', 'Все надписи сайта с поиском']]],
];

const PG_LANG_COL = ['az' => 0, 'en' => 1, 'ru' => 2];

function pg_norm(?string $s): string
{
    return trim(str_replace(["\r\n", "\r"], "\n", (string) $s));
}

/* Built-in text of a key in a language (what an emptied field gets back). */
function pg_default(string $key, string $lang): string
{
    return pg_norm(seed_texts()[$key][PG_LANG_COL[$lang]] ?? '');
}

/* Text as it is now in the database (the built-in one if the row is missing). */
function pg_current(string $key, string $lang): string
{
    $r = texts_all()[$key] ?? null;
    return $r ? pg_norm($r[$lang] ?? '') : pg_default($key, $lang);
}

function pg_changed(string $key, string $lang): bool
{
    return pg_current($key, $lang) !== pg_default($key, $lang);
}

function pg_keys(array $page): array
{
    return array_values(array_unique(array_merge(...array_map(fn($b) => $b[1], $page['blocks']))));
}

function pg_title(array $page): string
{
    return __($page['title']);
}

function pg_count_label(int $n): string
{
    if (admin_lang() === 'az') return $n . ' mətn';
    if (admin_lang() === 'en') return $n . ($n === 1 ? ' text' : ' texts');
    $m10 = $n % 10;
    $m100 = $n % 100;
    $w = $m10 === 1 && $m100 !== 11 ? 'надпись' : ($m10 >= 2 && $m10 <= 4 && ($m100 < 12 || $m100 > 14) ? 'надписи' : 'надписей');
    return "$n $w";
}

/* Languages in which the page has its own SEO title or description. */
function pg_seo_own(array $page): int
{
    $n = 0;
    foreach (LANGS as $l) {
        if (pg_changed($page['seo'][0], $l) || pg_changed($page['seo'][1], $l)) $n++;
    }
    return $n;
}

/* Other pages that show at least one of these texts. */
function pg_also_on(array $keys, string $self): array
{
    $out = [];
    foreach (ADMIN_PAGES as $pid => $p) {
        if ($pid === $self) continue;
        if (array_intersect($keys, pg_keys($p))) $out[] = pg_title($p);
    }
    return $out;
}

function pg_admin_url(string $target): string
{
    [$sec, $hash] = array_pad(explode('#', $target, 2), 2, '');
    return aurl($sec) . ($hash !== '' ? '#' . $hash : '');
}

/* One text in three languages: AZ on the left, the language picked in the header on the right. */
function pg_field(string $name, string $label, string $chip, array $vals, array $hints, bool $area, array $errs = [], int $count = 0): string
{
    $fid = 'f-' . trim(preg_replace('~[^a-z0-9]+~i', '-', $name), '-');
    $out = '<div class="pg-field' . ($errs ? ' is-invalid' : '') . '"><div class="pg-label"><span>' . e($label) . '</span>'
        . ($chip !== '' ? '<code class="key">' . e($chip) . '</code>' : '') . '</div><div class="langs">';
    foreach (LANGS as $l) {
        $v = (string) ($vals[$l] ?? '');
        $hint = (string) ($hints[$l] ?? '');
        $a = ' id="' . $fid . '-' . $l . '" name="' . e($name) . '[' . $l . ']" lang="' . $l . '" placeholder="' . e($hint) . '"' . ($count ? ' data-count="' . $count . '"' : '');
        $rows = max(2, min(10, (int) ceil(mb_strlen($v !== '' ? $v : $hint) / 60) + 1));
        $out .= '<div class="lang' . (isset($errs[$l]) ? ' is-bad' : '') . '" data-lg="' . $l . '"><label for="' . $fid . '-' . $l . '">' . strtoupper($l) . '</label>'
            . ($area ? '<textarea' . $a . ' rows="' . $rows . '" data-autosize>' . e($v) . '</textarea>' : '<input type="text"' . $a . ' value="' . e($v) . '">')
            . (isset($errs[$l]) ? '<p class="pg-err">' . e($errs[$l]) . '</p>' : '') . '</div>';
    }
    return $out . '</div></div>';
}

/* Language switch of the form: AZ is always on the left, the buttons choose the language on the right. */
function lang_pair(): string
{
    $out = '<div class="lgs" role="group" aria-label="' . e(__('Языки в форме')) . '"><span class="lg-main" title="' . e(__('Основной язык сайта: всегда слева')) . '">AZ</span><span class="lg-sep" aria-hidden="true"></span>';
    foreach (['ru', 'en'] as $l) {
        $out .= '<button type="button" class="lg-btn" data-lg-set="' . $l . '" aria-pressed="false" title="' . e(__('Показать справа: :lang', ['lang' => strtoupper($l)])) . '">' . strtoupper($l) . '</button>';
    }
    return $out . '</div>';
}

/* ---------- one page: save ---------- */

$pid = (string) ($_GET['id'] ?? '');
$page = ADMIN_PAGES[$pid] ?? null;
if ($action === 'edit' && !$page) back_to('pages');

$errors = [];
$posted = null;
if ($page && is_post() && $action === 'save') {
    $posted = $_POST;
    $keys = pg_keys($page);
    $new = [];   // key => [lang => text]
    $take = function (string $key, $vals, int $max) use (&$new, &$errors) {
        if (!is_array($vals)) return;
        foreach (LANGS as $l) {
            if (!isset($vals[$l]) || !is_string($vals[$l])) continue;
            $v = pg_norm(str_cut($vals[$l], $max));
            $def = pg_default($key, $l);
            // words in braces are filled in by the site (code, name…): they must stay in the text
            preg_match_all('~\{\w+\}~', $def, $need);
            foreach (array_unique($need[0]) as $ph) {
                if ($v !== '' && !str_contains($v, $ph)) $errors[$key][$l] = __('В тексте должно остаться :word: сайт подставит на это место нужное значение.', ['word' => $ph]);
            }
            $new[$key][$l] = $v === '' ? $def : $v;
        }
    };
    foreach ($keys as $key) $take($key, $_POST['t'][$key] ?? null, 2000);
    if ($page['seo']) {
        $take($page['seo'][0], $_POST['seo']['title'] ?? null, 200);
        $take($page['seo'][1], $_POST['seo']['desc'] ?? null, 500);
    }
    if (!$errors) {
        $rowsByKey = [];
        foreach (rows('SELECT id, tkey, az, en, ru FROM texts') as $r) $rowsByKey[$r['tkey']] = $r;
        $sort = (int) val('SELECT MAX(sort) FROM texts');
        $n = 0;
        foreach ($new as $key => $vals) {
            $r = $rowsByKey[$key] ?? null;
            if ($r) {
                $diff = array_filter($vals, fn($v, $l) => pg_norm($r[$l] ?? '') !== $v, ARRAY_FILTER_USE_BOTH);
                if ($diff) { update('texts', $diff, (int) $r['id']); $n++; }
            } else {
                $data = ['tkey' => $key, 'grp' => strstr($key, '.', true) ?: $key, 'sort' => ++$sort];
                foreach (LANGS as $l) $data[$l] = $vals[$l] ?? pg_default($key, $l);
                insert('texts', $data);
                $n++;
            }
        }
        flash('success', $n ? __('Сохранено. Изменения уже на сайте.') : __('Изменений нет.'));
        back_to('pages', ['action' => 'edit', 'id' => $pid]);
    }
}

/* ---------- one page: form ---------- */

if ($page) {
    $title = pg_title($page);
    admin_header(__('Страницы'));
    $val = function (string $key, string $l) use ($posted): string {
        return $posted !== null && isset($posted['t'][$key][$l]) && is_string($posted['t'][$key][$l]) ? (string) $posted['t'][$key][$l] : pg_current($key, $l);
    };
    $hints = function (string $key): array {
        $h = [];
        foreach (LANGS as $l) $h[$l] = pg_default($key, $l) ?: pg_default($key, 'az');
        return $h;
    };
    $gi = admin_lang(); // page names in the "also on" note: in the admin language (site texts have ru, az and en)
    ?>
<form method="post" action="<?= e(aurl('pages', ['action' => 'save', 'id' => $pid])) ?>" class="card pg-form" data-dirty>
  <?= csrf_field() ?>
  <div class="card-head pg-head">
    <div class="pg-head-l"><h2><?= e($title) ?></h2><?= lang_pair() ?></div>
    <a class="link" href="<?= e(aurl('pages')) ?>"><?= e(__('← Все страницы')) ?></a>
  </div>
  <?php if ($errors): ?>
    <div class="alert alert-error" role="alert"><?= icon('x') ?><span><?= e(__('Не сохранено: проверьте поля, отмеченные красным, на всех трёх языках.')) ?></span></div>
  <?php endif; ?>

  <?php if ($page['path'] !== null): ?>
    <div class="pg-field">
      <div class="pg-label"><span><?= e(__('Адрес страницы')) ?></span></div>
      <div class="addr">
        <input type="text" value="<?= e(url($page['path'])) ?>" readonly aria-label="<?= e(__('Адрес страницы')) ?>">
        <a class="btn btn-ghost" href="<?= e(url($page['path'])) ?>" target="_blank" rel="noopener"><span><?= e(__('Открыть')) ?></span><?= icon('external') ?></a>
      </div>
      <p class="pg-hint"><?= e(__('Адрес не меняется: на нём держатся позиции страницы в поиске. На английском и русском — с приставкой /en/ и /ru/.')) ?></p>
    </div>
  <?php else: ?>
    <p class="pg-hint"><?= e(__('Эти надписи видны на всех страницах сайта: верхняя полоса, меню, подвал, окно запроса цены.')) ?></p>
  <?php endif; ?>

  <?php if ($page['seo']):
      [$tk, $dk] = $page['seo'];
      $seoVals = ['title' => [], 'desc' => []];
      foreach (LANGS as $l) {
          foreach (['title' => $tk, 'desc' => $dk] as $part => $key) {
              $seoVals[$part][$l] = $posted !== null ? (string) ($posted['seo'][$part][$l] ?? '') : (pg_changed($key, $l) ? pg_current($key, $l) : '');
          }
      }
  ?>
    <h3 class="pg-block"><?= e(__('SEO — для поисковиков')) ?></h3>
    <?= pg_field('seo[title]', __('SEO-заголовок (title)'), '', $seoVals['title'], $hints($tk), false, $errors[$tk] ?? [], 60) ?>
    <?= pg_field('seo[desc]', __('SEO-описание (description)'), '', $seoVals['desc'], $hints($dk), true, $errors[$dk] ?? [], 160) ?>
    <p class="pg-hint"><?= e(__('Заголовок виден на вкладке браузера и в результатах поиска, описание — под ним. Пока поле пустое, сайт ставит текст, который показан в нём серым.')) ?></p>
  <?php endif; ?>

  <?php $more = array_values(array_filter($page['more'], fn($m) => can_open(strtok($m[0], '#')))); // only sections this user may open ?>
  <?php if ($more): ?>
    <p class="pg-more"><?= e(__('Ещё на этой странице:')) ?>
      <?php foreach ($more as $i => [$target, $label]): ?><?= $i ? ', ' : ' ' ?><a class="link" href="<?= e(pg_admin_url($target)) ?>"><?= e(__($label)) ?></a><?php endforeach; ?>.
    </p>
  <?php endif; ?>

  <p class="pg-note"><?= e(__('Ниже — все надписи страницы. Чтобы вернуть прежний текст, сотрите поле и сохраните. <1>текст</1> — выделенная цветом часть, <br> — перенос строки, слова в фигурных скобках, например {code}, сайт подставляет сам.')) ?></p>

  <?php foreach ($page['blocks'] as [$block, $keys]): $also = pg_also_on($keys, $pid); ?>
    <h3 class="pg-block"><?= e(__($block)) ?></h3>
    <?php if ($also): ?><p class="pg-hint pg-also"><?= e(__('Эти надписи видны и на других страницах: :pages.', ['pages' => implode(', ', $also)])) ?></p><?php endif; ?>
    <?php foreach ($keys as $key):
        $vals = [];
        $long = false;
        foreach (LANGS as $l) {
            $vals[$l] = $val($key, $l);
            $long = $long || mb_strlen(pg_default($key, $l)) > 70 || mb_strlen($vals[$l]) > 70;
        }
        $name = pg_current($key, $gi) ?: pg_current($key, 'az') ?: $key;
        $name = preg_replace('~</?\d>|<br\s*/?>~', ' ', $name);
    ?>
      <?= pg_field('t[' . $key . ']', mb_strlen($name) > 64 ? rtrim(mb_substr($name, 0, 64)) . '…' : $name, $key, $vals, $hints($key), $long, $errors[$key] ?? []) ?>
    <?php endforeach; ?>
  <?php endforeach; ?>

  <div class="form-bar form-bar-sticky">
    <button class="btn btn-primary" type="submit"><?= icon('check') ?><span><?= e(__('Сохранить')) ?></span></button>
    <a class="btn btn-ghost" href="<?= e(aurl('pages')) ?>"><?= e(__('Отмена')) ?></a>
  </div>
</form>
<?php
    admin_footer();
    return;
}

/* ---------- list ---------- */

admin_header(__('Страницы'));
?>
<section class="card">
  <div class="card-head">
    <h2><?= e(__('Страницы сайта')) ?></h2>
    <span class="muted"><?= e(__('адрес, надписи и заголовки для поисковиков на трёх языках')) ?></span>
  </div>
  <div class="table-wrap">
    <table class="table pg-table">
      <thead><tr><th><?= e(__('Страница')) ?></th><th><?= e(__('Адрес')) ?></th><th><?= e(__('Надписи')) ?></th><th>SEO</th><th></th></tr></thead>
      <tbody>
      <?php foreach (ADMIN_PAGES as $id => $p):
          $keys = pg_keys($p);
          $changed = count(array_filter($keys, fn($k) => pg_changed($k, 'az') || pg_changed($k, 'en') || pg_changed($k, 'ru')));
          $edit = aurl('pages', ['action' => 'edit', 'id' => $id]);
      ?>
        <tr data-href="<?= e($edit) ?>">
          <td><a class="strong" href="<?= e($edit) ?>"><?= e(pg_title($p)) ?></a><small><?= e(pg_count_label(count($keys))) ?></small></td>
          <td class="nowrap"><?= $p['path'] === null ? '<span class="muted">' . e(__('на всех страницах')) . '</span>' : '<code class="addr-chip">' . e(url($p['path'])) . '</code>' ?></td>
          <td class="nowrap"><span class="dot dot-ok"></span><?= e($changed ? __('изменено: :n', ['n' => $changed]) : __('стандартные')) ?></td>
          <td class="nowrap">
            <?php if (!$p['seo']): ?><span class="muted">—</span>
            <?php else: $own = pg_seo_own($p); ?>
              <span class="dot <?= $own === count(LANGS) ? 'dot-ok' : 'dot-auto' ?>"></span><?= e($own === count(LANGS) ? __('заполнено') : ($own ? __('заполнено: :n из 3 языков', ['n' => $own]) : __('автоматически'))) ?>
            <?php endif; ?>
          </td>
          <td class="row-actions">
            <a class="btn btn-ghost btn-sm" href="<?= e($edit) ?>"><?= icon('edit') ?><span><?= e(__('Редактировать')) ?></span></a>
            <?php if ($p['path'] !== null): ?><a class="btn btn-ghost btn-sm" href="<?= e(url($p['path'])) ?>" target="_blank" rel="noopener" title="<?= e(__('Открыть на сайте')) ?>"><?= icon('external') ?><span><?= e(__('Открыть')) ?></span></a><?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php admin_footer();
