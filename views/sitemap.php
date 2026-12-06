<?php
/* sitemap.xml: every page in az / en / ru with hreflang links. */
$priority = ['' => '1.0', 'xidmetler' => '0.9', 'izleme' => '0.8', 'qiymet-sorgusu' => '0.8', 'haqqimizda' => '0.7', 'elaqe' => '0.7', 'emekdaslar' => '0.6'];
$lastmod = date('Y-m-d', strtotime((string) (val('SELECT MAX(updated_at) FROM services') ?: 'now')) ?: time());

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
<?php foreach (array_keys(SITE_ROUTES) as $route): ?>
<?php foreach (LANGS as $l): ?>
  <url>
    <loc><?= e(abs_url(lurl($route, $l))) ?></loc>
<?php foreach (LANGS as $alt): ?>
    <xhtml:link rel="alternate" hreflang="<?= $alt ?>" href="<?= e(abs_url(lurl($route, $alt))) ?>"/>
<?php endforeach; ?>
    <xhtml:link rel="alternate" hreflang="x-default" href="<?= e(abs_url(lurl($route, 'az'))) ?>"/>
    <lastmod><?= $lastmod ?></lastmod>
    <priority><?= $priority[$route] ?? '0.5' ?></priority>
  </url>
<?php endforeach; ?>
<?php endforeach; ?>
</urlset>
