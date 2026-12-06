<?php
/* About us. */
$page['title'] = t('meta.about');
$page['desc'] = t('meta.aboutDesc');
$page['image'] = setting('about_img1', SITE_DEFAULT_IMG['about_img1']);
?>
<?= block('page-hero', ['crumb' => t('nav.about'), 'title' => e(t('about.title')), 'lead' => t('about.slogan2')]) ?>
<?= block('about', ['full' => true]) ?>
<?= block('how') ?>
<?= block('partners-marquee', ['partners' => site_partners()]) ?>
<?= block('cta') ?>
