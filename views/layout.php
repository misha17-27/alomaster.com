<?php
/*
 * Page frame: <head>, top bar, header with the menu, footer, WhatsApp button, price request dialog.
 * $page    — set by the page template: key (menu item), path (address, for canonical/hreflang),
 *            title, desc, image, preload, noindex, jsonld
 * $content — the page body (HTML)
 */
$lang = current_lang();
$key = $page['key'] ?? '';
$path = $page['path'] ?? '';
$title = $page['title'] ?? t('meta.title');
$desc = $page['desc'] ?? t('meta.desc1');
$canon = abs_url(lurl($path));
$is404 = $key === '404';
// link preview picture (a full URL) and its size, so Facebook and WhatsApp show it on the first share
$shareImg = share_image((string) ($page['image'] ?? ''));
$img = media_url($shareImg);
$imgSize = $img && !preg_match('~^(https?:)?//~i', $shareImg) ? @getimagesize(PUBLIC_DIR . '/' . ltrim($shareImg, '/')) : false;
$locales = ['az' => 'az_AZ', 'en' => 'en_US', 'ru' => 'ru_RU'];
$siteName = setting('site_name', 'ALOMaster.com');
// structured data: the page's own (one object or a list), plus breadcrumbs on inner pages
$jsonld = $page['jsonld'] ?? [];
if (isset($jsonld['@type'])) $jsonld = [$jsonld];
if (isset(SITE_CRUMBS[$key])) $jsonld[] = breadcrumb_jsonld(t(SITE_CRUMBS[$key]), $path);
$fonts = 'https://fonts.googleapis.com/css2?family=Onest:wght@400;500;600;700;800&display=swap';
$phone = setting('phone');
$phone2 = setting('phone2');
$email = setting('email');
$address = setting('address_' . $lang, setting('address_az'));
$price = lurl('qiymet-sorgusu');
$wa = site_wa();
$socials = site_socials();
$footServices = array_slice(site_services(), 0, 6);
// result of a form sent without JavaScript (?sorgu=ok|err); pages with the form inline show it there
$toast = '';
if (isset($_GET['sorgu']) && empty($GLOBALS['site_inline_form'])) $toast = $_GET['sorgu'] === 'ok' ? 'ok' : 'err';
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="robots" content="<?= !empty($page['noindex']) ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' ?>">
<?php if (!$is404): /* a missing address has no address of its own to name */ ?>
<link rel="canonical" href="<?= e($canon) ?>">
<?php foreach (LANGS as $l): ?>
<link rel="alternate" hreflang="<?= $l ?>" href="<?= e(abs_url(lurl($path, $l))) ?>">
<?php endforeach; ?>
<link rel="alternate" hreflang="x-default" href="<?= e(abs_url(lurl($path, 'az'))) ?>">
<?php endif; ?>
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e($siteName) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<?php if (!$is404): ?>
<meta property="og:url" content="<?= e($canon) ?>">
<?php endif; ?>
<meta property="og:locale" content="<?= $locales[$lang] ?>">
<?php foreach (LANGS as $l): if ($l !== $lang): ?>
<meta property="og:locale:alternate" content="<?= $locales[$l] ?>">
<?php endif; endforeach; ?>
<?php if ($img): ?>
<meta property="og:image" content="<?= e(abs_url($img)) ?>">
<?php if ($imgSize): ?>
<meta property="og:image:width" content="<?= (int) $imgSize[0] ?>">
<meta property="og:image:height" content="<?= (int) $imgSize[1] ?>">
<?php endif; ?>
<?php endif; ?>
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#0B1B33">
<?php if ($fav = media_url(setting('favicon'))): ?>
<link rel="icon" href="<?= e($fav) ?>">
<link rel="apple-touch-icon" href="<?= e($fav) ?>">
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php /* the web font does not hold up the first paint: the text shows at once in a fallback of the same size (site.css) */ ?>
<link rel="preload" as="style" href="<?= e($fonts) ?>" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="<?= e($fonts) ?>"></noscript>
<link rel="stylesheet" href="<?= e(asset('assets/css/site.css')) ?>">
<?php if (!empty($page['preload'])): ?>
<link rel="preload" as="image" href="<?= e($page['preload']) ?>" fetchpriority="high">
<?php endif; ?>
<script>document.documentElement.classList.add('js')</script>
<?php foreach ($jsonld as $ld): ?>
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<?php endforeach; ?>
<?= setting('head_code') ?>

</head>
<body class="page-<?= e($key ?: 'other') ?>">
<?= svg_sprite() ?>

<div class="topbar">
  <div class="container">
    <div class="topbar-info">
      <?php if ($email): ?><a class="tb-mail" href="mailto:<?= e($email) ?>"><?= ic('i-mail') ?><?= e($email) ?></a><?php endif; ?>
      <?php if ($phone): ?><a href="<?= e(site_tel()) ?>"><?= ic('i-phone') ?><?= e($phone) ?></a><?php endif; ?>
      <span><?= ic('i-clock') ?><?= e(t('top.hours')) ?></span>
    </div>
    <div class="topbar-right">
      <a href="<?= e(lurl('izleme')) ?>"><?= ic('i-scan') ?><?= e(t('top.track')) ?></a>
      <a class="wa" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= ic('i-wa', 'ico-fill') ?>WhatsApp</a>
    </div>
  </div>
</div>

<header class="header" id="header">
  <div class="container">
    <a href="<?= e(lurl('')) ?>" class="logo" aria-label="<?= e($siteName) ?>"><?= site_logo() ?></a>
    <nav class="nav" id="nav" aria-label="<?= e(t('nav.menu')) ?>">
      <?php foreach (SITE_NAV as $k => [$route, $tk]): ?>
        <a href="<?= e(lurl($route)) ?>"<?= $k === $key ? ' class="active" aria-current="page"' : '' ?>><?= e(t($tk)) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="header-cta">
      <?= lang_switch() ?>
      <?php if ($phone): ?><a class="icon-btn" href="<?= e(site_tel()) ?>" aria-label="<?= e(t('cta.call')) ?>"><?= ic('i-phone') ?></a><?php endif; ?>
      <a class="btn btn-primary btn-sm" href="<?= e($price) ?>" data-open-price><?= e(t('cta.price')) ?></a>
      <button class="icon-btn burger" id="burger" type="button" aria-label="<?= e(t('nav.menu')) ?>" aria-controls="mnav" aria-expanded="false"><?= ic('i-menu', 'i-open') ?><?= ic('i-x', 'i-close') ?></button>
    </div>
  </div>
</header>

<?php /* mobile menu (screens under 1200px): logo, language, links; phone, socials and hours at the bottom */ ?>
<div class="mnav" id="mnav" role="dialog" aria-modal="true" aria-label="<?= e(t('nav.menu')) ?>" inert>
  <div class="mnav-panel">
    <div class="mnav-head">
      <a href="<?= e(lurl('')) ?>" class="logo" aria-label="<?= e($siteName) ?>"><?= site_logo() ?></a>
      <details class="mlang">
        <summary aria-label="<?= e(t('nav.lang')) ?>"><?= strtoupper($lang) ?><?= ic('i-chev') ?></summary>
        <div class="mlang-list">
          <?php foreach (LANGS as $l): ?>
            <a href="<?= e(lang_url($l)) ?>" hreflang="<?= $l ?>" lang="<?= $l ?>"<?= $l === $lang ? ' aria-current="true"' : '' ?>><?= strtoupper($l) ?></a>
          <?php endforeach; ?>
        </div>
      </details>
      <button class="mnav-close" type="button" data-close-menu aria-label="<?= e(t('form.close')) ?>"><?= ic('i-x') ?></button>
    </div>
    <nav class="mnav-links" aria-label="<?= e(t('nav.menu')) ?>">
      <?php foreach (SITE_NAV as $k => [$route, $tk]): ?>
        <a href="<?= e(lurl($route)) ?>"<?= $k === $key ? ' class="active" aria-current="page"' : '' ?>><?= e(t($tk)) ?></a>
      <?php endforeach; ?>
      <a href="<?= e($price) ?>" data-open-price<?= $key === 'price' ? ' class="active" aria-current="page"' : '' ?>><?= e(t('cta.price')) ?></a>
    </nav>
    <div class="mnav-foot">
      <?php if ($phone): ?><a class="btn btn-primary mnav-call" href="<?= e(site_tel()) ?>"><?= ic('i-phone') ?><?= e($phone) ?></a><?php endif; ?>
      <?php if ($socials || $wa): ?>
        <div class="mnav-soc">
          <?php foreach ($socials as $k => $u): ?>
            <a href="<?= e($u) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($k)) ?>"><?= ic('i-' . $k) ?></a>
          <?php endforeach; ?>
          <?php if ($wa): ?><a href="<?= e($wa) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?= ic('i-wa', 'ico-fill') ?></a><?php endif; ?>
        </div>
      <?php endif; ?>
      <p class="mnav-note"><?= e(t('top.hours')) ?></p>
    </div>
  </div>
</div>

<main id="main">
<?= $content ?>
</main>

<footer class="footer">
  <div class="container footer-grid">
    <div class="f-brand">
      <a href="<?= e(lurl('')) ?>" class="f-logo" aria-label="<?= e($siteName) ?>">
        <?php if ($light = media_url(setting('logo_light'))): ?>
          <img src="<?= e($light) ?>" alt="<?= e($siteName) ?>" loading="lazy">
        <?php else: ?>
          <span class="flogo"><span class="a">alo</span><span class="m">master</span><span class="c">.com</span></span>
        <?php endif; ?>
      </a>
      <p><?= e(t('ft.desc')) ?></p>
      <?php if ($socials): ?>
        <div class="socials">
          <?php foreach ($socials as $k => $u): ?>
            <a href="<?= e($u) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($k)) ?>"><?= ic('i-' . $k) ?></a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <div>
      <h2 class="f-h"><?= e(t('nav.menu')) ?></h2>
      <ul>
        <?php foreach (SITE_NAV as $k => [$route, $tk]): ?>
          <li><a href="<?= e(lurl($route)) ?>"><?= e(t($k === 'tracking' ? 'nav.tracking' : $tk)) ?></a></li>
        <?php endforeach; ?>
        <li><a href="<?= e($price) ?>" data-open-price><?= e(t('cta.price')) ?></a></li>
      </ul>
    </div>
    <div>
      <h2 class="f-h"><?= e(t('nav.services')) ?></h2>
      <ul>
        <?php foreach ($footServices as $s): ?>
          <li><a href="<?= e(lurl('xidmetler#' . $s['slug'])) ?>"><?= e(loc($s, 'title')) ?></a></li>
        <?php endforeach; ?>
        <li><a class="f-more" href="<?= e(lurl('xidmetler')) ?>"><?= e(t('svc.all')) ?> →</a></li>
      </ul>
    </div>
    <div>
      <h2 class="f-h"><?= e(t('nav.contact')) ?></h2>
      <ul class="fc">
        <?php if ($phone): ?><li><?= ic('i-phone') ?><a href="<?= e(site_tel()) ?>"><?= e($phone) ?></a></li><?php endif; ?>
        <?php if ($phone2): ?><li><?= ic('i-phone') ?><a href="<?= e(tel_href($phone2)) ?>"><?= e($phone2) ?></a></li><?php endif; ?>
        <?php if ($email): ?><li><?= ic('i-mail') ?><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></li><?php endif; ?>
        <li><?= ic('i-clock') ?><span><?= e(t('top.hours')) ?></span></li>
        <?php if ($address): ?><li><?= ic('i-pin') ?><span><?= nl2br(e($address)) ?></span></li><?php endif; ?>
        <?php if ($wa): ?><li><?= ic('i-wa', 'ico-fill wa-ic') ?><a href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= e(t('cta.wa2')) ?></a></li><?php endif; ?>
      </ul>
    </div>
  </div>
  <div class="container footer-bottom">
    <span><?= e(preg_replace('/©\s*\d{4}/u', '© ' . date('Y'), t('ft.copy'))) ?></span>
    <span><?= e(t('ft.repair')) ?></span>
    <?php if ($credit = site_credit()): ?><span class="f-credit"><?= $credit /* escaped in site_credit() */ ?></span><?php endif; ?>
  </div>
</footer>

<?php if ($wa): ?>
<a class="wa-float" href="<?= e($wa) ?>" target="_blank" rel="noopener" aria-label="<?= e(t('cta.wa')) ?>"><?= ic('i-wa', 'ico-fill') ?></a>
<?php endif; ?>

<dialog class="modal" id="priceModal" aria-labelledby="pmTitle">
  <?= block('price-form', ['variant' => 'modal']) ?>
</dialog>

<div class="toast<?= $toast === 'err' ? ' toast-err' : '' ?>" id="toast" role="status" aria-live="polite"<?= $toast ? ' data-msg="' . e(t($toast === 'ok' ? 'form.ok' : 'form.err')) . '"' : '' ?>></div>

<?php [$tsKey] = turnstile_keys(); ?>
<script>window.ALM = <?= json_encode(['sending' => t('pg.sending'), 'netErr' => t('pg.netErr'), 'ts' => $tsKey], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;<?php if ($tsKey !== ''): ?> window.almTs = function () { ALM.tsOn = 1; if (ALM.tsDraw) ALM.tsDraw(); };<?php endif; ?></script>
<script src="<?= e(asset('assets/js/site.js')) ?>" defer></script>
<?php if ($tsKey !== ''): ?>
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit&amp;onload=almTs" async defer></script>
<?php endif; ?>
<?= setting('body_code') ?>

</body>
</html>
