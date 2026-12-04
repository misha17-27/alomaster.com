<?php
/* Site settings: contacts, WhatsApp, social links, branding, orders, custom code. */

$text = ['site_name', 'phone', 'phone2', 'whatsapp', 'email', 'hours', 'instagram', 'facebook', 'tiktok', 'youtube', 'telegram', 'linkedin', 'order_prefix', 'notify_email'];
$areas = ['wa_text_az', 'wa_text_en', 'wa_text_ru', 'address_az', 'address_en', 'address_ru', 'wa_order_text', 'map_embed', 'head_code', 'body_code'];
$images = ['logo' => 'brand', 'logo_light' => 'brand', 'favicon' => 'brand', 'og_image' => 'brand', 'about_img1' => 'site', 'about_img2' => 'site'];
$links = ['instagram', 'facebook', 'tiktok', 'youtube', 'telegram', 'linkedin'];

if (is_post() && $action === 'save') {
    $errors = [];
    if (post('email') !== '' && !filter_var(post('email'), FILTER_VALIDATE_EMAIL)) $errors[] = __('Неверный e-mail.');
    if (post('notify_email') !== '' && !filter_var(post('notify_email'), FILTER_VALIDATE_EMAIL)) $errors[] = __('Неверный e-mail для уведомлений.');
    if (!$errors) {
        foreach ($text as $k) if (isset($_POST[$k])) setting_set($k, in_array($k, $links, true) ? safe_link(str_cut(post($k), 500)) : str_cut(post($k), 500));
        foreach ($areas as $k) if (isset($_POST[$k])) setting_set($k, str_cut((string) $_POST[$k], 20000));
        try {
            foreach ($images as $k => $folder) setting_set($k, handle_image($k, $folder, setting($k)) ?? '');
        } catch (RuntimeException $ex) {
            $errors[] = $ex->getMessage();
        }
    }
    foreach ($errors as $er) flash('error', $er);
    if (!$errors) flash('success', __('Настройки сохранены.'));
    redirect(aurl('settings') . '#' . preg_replace('/[^a-z]/', '', post('_tab', 'contacts')));
}

$s = settings_all(true);
$v = fn($k) => $s[$k] ?? '';

admin_header(__('Настройки'), '', e(__('Контакты, WhatsApp, соцсети, логотип и служебные параметры сайта.')));
?>
<form method="post" enctype="multipart/form-data" action="<?= e(aurl('settings', ['action' => 'save'])) ?>" class="form" data-dirty data-tabs>
  <?= csrf_field() ?>
  <input type="hidden" name="_tab" value="contacts" data-tab-input>
  <div class="tabs tabs-js">
    <a href="#contacts" data-tab="contacts" class="on"><?= e(__('Контакты')) ?></a>
    <a href="#whatsapp" data-tab="whatsapp">WhatsApp</a>
    <a href="#social" data-tab="social"><?= e(__('Соцсети')) ?></a>
    <a href="#brand" data-tab="brand"><?= e(__('Логотип и SEO')) ?></a>
    <a href="#orders" data-tab="orders"><?= e(__('Заказы и уведомления')) ?></a>
    <a href="#code" data-tab="code"><?= e(__('Код на сайте')) ?></a>
  </div>

  <section class="card" data-pane="contacts">
    <div class="cols-2">
      <?= field_text('site_name', __('Название сайта'), $v('site_name')) ?>
      <?= field_text('email', 'E-mail', $v('email'), ['type' => 'email']) ?>
      <?= field_text('phone', __('Телефон'), $v('phone'), ['type' => 'tel']) ?>
      <?= field_text('phone2', __('Второй телефон'), $v('phone2'), ['type' => 'tel']) ?>
      <?= field_text('hours', __('Часы работы'), $v('hours'), ['placeholder' => '11:00 – 22:00'], e(__('Подпись «İş saatları» редактируется в разделе «Тексты сайта» → Верхняя панель.'))) ?>
    </div>
    <div class="card-head"><h2><?= e(__('Адрес')) ?></h2><?= lang_tabs() ?></div>
    <?= field_ml('address', __('Адрес'), $s, 'textarea', ['rows' => 2]) ?>
    <?= field_textarea('map_embed', __('Карта (код iframe из Google Maps)'), $v('map_embed'), ['rows' => 3, 'class' => 'mono']) ?>
  </section>

  <section class="card" data-pane="whatsapp" hidden>
    <?= field_text('whatsapp', __('Номер WhatsApp'), $v('whatsapp'), ['type' => 'tel', 'placeholder' => '994705225000'], e(__('В международном формате, без +. Используется для кнопки «WhatsApp-a yazın» на сайте.'))) ?>
    <?php if ($wa = wa_link($v('whatsapp'))): ?><p class="hint"><?= e(__('Проверить:')) ?> <a class="link" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= e($wa) ?></a></p><?php endif; ?>
    <div class="card-head"><h2><?= e(__('Текст первого сообщения')) ?></h2><?= lang_tabs() ?></div>
    <?= field_ml('wa_text', __('Сообщение'), $s, 'textarea', ['rows' => 2]) ?>
  </section>

  <section class="card" data-pane="social" hidden>
    <div class="cols-2">
      <?php foreach ($links as $k): ?>
        <?= field_text($k, ucfirst($k), $v($k), ['type' => 'url', 'placeholder' => 'https://…']) ?>
      <?php endforeach; ?>
    </div>
    <p class="hint"><?= e(__('Пустые ссылки на сайте не показываются.')) ?></p>
  </section>

  <section class="card" data-pane="brand" hidden>
    <div class="cols-2">
      <?= field_image('logo', __('Логотип'), $v('logo'), e(__('PNG с прозрачным фоном, ~400×100 px.'))) ?>
      <?= field_image('logo_light', __('Логотип для тёмного фона'), $v('logo_light')) ?>
      <?= field_image('favicon', __('Иконка сайта (favicon)'), $v('favicon'), e(__('PNG или ICO, квадрат 512×512 px.'))) ?>
      <?= field_image('og_image', __('Картинка для соцсетей (Open Graph)'), $v('og_image'), e(__('1200×630 px. Показывается при отправке ссылки в WhatsApp, Facebook и т.д.'))) ?>
    </div>
    <div class="card-head"><h2><?= e(__('Фото в блоке «О нас»')) ?></h2></div>
    <div class="cols-2">
      <?= field_image('about_img1', __('Большое фото'), $v('about_img1'), e(__('Примерно 1000×900 px.'))) ?>
      <?= field_image('about_img2', __('Маленькое фото'), $v('about_img2'), e(__('Квадрат, примерно 600×600 px.'))) ?>
    </div>
    <p class="hint"><?= e(__('Заголовок и описание страниц для Google (title / description) — в разделе «Тексты сайта» → SEO.')) ?> <a class="link" href="<?= e(aurl('texts', ['grp' => 'meta'])) ?>"><?= e(__('Открыть')) ?> →</a></p>
  </section>

  <section class="card" data-pane="orders" hidden>
    <div class="cols-2">
      <?= field_text('order_prefix', __('Префикс кода отслеживания'), $v('order_prefix'), ['placeholder' => 'ALM-'], e(__('Код = префикс + 6 случайных цифр, например ALM-482913.'))) ?>
      <?= field_text('notify_email', __('E-mail для уведомлений о новых запросах цены'), $v('notify_email'), ['type' => 'email'], e(__('Пусто — письма не отправляются.'))) ?>
    </div>
    <?= field_textarea('wa_order_text', __('Шаблон сообщения клиенту в WhatsApp'), $v('wa_order_text'), ['rows' => 5],
        e(__('Подстановки: {name} — имя, {device} — устройство, {code} — код, {status} — статус, {link} — ссылка отслеживания, {cost} — стоимость.'))) ?>
  </section>

  <section class="card" data-pane="code" hidden>
    <?= field_textarea('head_code', __('Код в <head> (Google Analytics, Meta Pixel, верификация)'), $v('head_code'), ['rows' => 6, 'class' => 'mono']) ?>
    <?= field_textarea('body_code', __('Код перед </body> (онлайн-чат и т.п.)'), $v('body_code'), ['rows' => 6, 'class' => 'mono']) ?>
    <p class="hint"><?= e(__('Вставляется на все страницы сайта как есть. Добавляйте только код из надёжных источников.')) ?></p>
  </section>

  <div class="form-bar form-bar-sticky">
    <button class="btn btn-primary" type="submit"><?= icon('check') ?><span><?= e(__('Сохранить настройки')) ?></span></button>
  </div>
</form>
<?php admin_footer();
