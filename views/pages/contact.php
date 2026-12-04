<?php
/* Contacts: phone, WhatsApp, e-mail, hours, address, map and a message form. */
$lang = current_lang();
$phone = setting('phone');
$phone2 = setting('phone2');
$email = setting('email');
$address = setting('address_' . $lang, setting('address_az'));
$wa = site_wa();
$socials = site_socials();

// map: only the src of a Google Maps embed (the admin pastes the whole <iframe> code)
$map = '';
if (preg_match('~src=["\']?(https://(?:www\.)?google\.[a-z.]+/maps/embed[^"\'\s>]*)~i', setting('map_embed'), $m)
    || preg_match('~^(https://(?:www\.)?google\.[a-z.]+/maps/embed\S*)$~i', trim(setting('map_embed')), $m)) {
    $map = html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

$cards = [];
if ($phone) $cards[] = ['i-phone', '', t('price.phone'), $phone . ($phone2 ? "\n" . $phone2 : ''), site_tel(), t('cta.call')];
if ($wa) $cards[] = ['i-wa', 'ci-wa', 'WhatsApp', t('pg.waFast'), $wa, t('cta.wa')];
if ($email) $cards[] = ['i-mail', '', t('price.email'), $email, 'mailto:' . $email, ''];
$cards[] = ['i-clock', '', t('price.hours'), setting('hours', '11:00 – 22:00'), '', ''];
if ($address) $cards[] = ['i-pin', '', t('pg.address'), $address, '', ''];

$page['title'] = t('meta.contact');
$page['desc'] = t('meta.contactDesc');
$page['jsonld'] = org_jsonld();
?>
<?= block('page-hero', ['crumb' => t('nav.contact'), 'title' => e(t('pg.contactTitle')), 'lead' => t('pg.contactLead')]) ?>

<section class="page-sec">
  <div class="container">
    <div class="contact-grid">
      <?php foreach ($cards as [$icon, $cls, $label, $value, $href, $go]):
        $tag = $href ? 'a' : 'div';
        $ext = str_starts_with($href, 'http');
      ?>
        <<?= $tag ?> class="c-card reveal"<?= $href ? ' href="' . e($href) . '"' . ($ext ? ' target="_blank" rel="noopener"' : '') : '' ?>>
          <span class="ci <?= $cls ?>"><?= ic($icon, $icon === 'i-wa' ? 'ico-fill' : '') ?></span>
          <span class="c-txt"><small><?= e($label) ?></small><b><?= nl2br(e($value)) ?></b></span>
          <?php if ($go): ?><span class="go"><?= e($go) ?> <?= ic('i-arrow') ?></span><?php endif; ?>
        </<?= $tag ?>>
      <?php endforeach; ?>
    </div>

    <div class="contact-split">
      <?= block('price-form', ['title' => t('pg.writeUs')]) ?>
      <div class="contact-side">
        <?php if ($map): ?>
          <div class="map reveal"><iframe src="<?= e($map) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="<?= e(t('pg.address')) ?>" allowfullscreen></iframe></div>
        <?php endif; ?>
        <?= block('next-steps') ?>
        <?php if ($socials): ?>
          <div class="side-card reveal">
            <h3><?= e(t('pg.social')) ?></h3>
            <div class="socials-lg">
              <?php foreach ($socials as $k => $u): ?>
                <a href="<?= e($u) ?>" target="_blank" rel="noopener"><?= ic('i-' . $k) ?><?= e(ucfirst($k)) ?></a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
