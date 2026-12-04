<?php
/*
 * Initial content (from ALOMaster.docx and the design prototypes).
 * Images point to the current alomaster.com uploads until they are replaced from the admin panel.
 * Service body format: one line = one bullet, "Title: text".
 */

const OLD_UPLOADS = 'https://alomaster.com/wp-content/uploads/';

function seed_settings(): array
{
    return [
        'site_name'     => 'ALOMaster.com',
        'phone'         => '070 522 50 00',
        'phone2'        => '',
        'whatsapp'      => '994705225000',
        'wa_text_az'    => 'Salam! ALOMaster.com saytından yazıram.',
        'wa_text_en'    => 'Hello! I am writing from the ALOMaster.com website.',
        'wa_text_ru'    => 'Здравствуйте! Пишу с сайта ALOMaster.com.',
        'email'         => 'info@alomaster.com',
        'hours'         => '11:00 – 22:00',
        'address_az'    => '',
        'address_en'    => '',
        'address_ru'    => '',
        'map_embed'     => '',
        'instagram'     => '',
        'facebook'      => '',
        'tiktok'        => '',
        'youtube'       => '',
        'telegram'      => '',
        'linkedin'      => '',
        'logo'          => OLD_UPLOADS . '2019/11/gggu.png',
        'logo_light'    => '',
        'favicon'       => '',
        'og_image'      => '',
        'order_prefix'  => 'ALM-',
        'wa_order_text' => "Salam, {name}! {device} cihazınız ALOMaster.com servisinə qəbul edildi.
İzləmə kodu: {code}
Status: {status}
Onlayn izləmək üçün: {link}",
        'notify_email'  => 'info@alomaster.com',
        'head_code'     => '',
        'body_code'     => '',
    ];
}

function seed_texts(): array
{
    static $cache = null;
    if ($cache !== null) return $cache;
    $json = json_decode((string) file_get_contents(__DIR__ . '/seed/texts.json'), true) ?: [];
    // extra keys used by the PHP pages (tracking result, forms)
    $json += [
        'trk.notfound'  => ['Bu kodla sifariş tapılmadı. Kodu yoxlayıb yenidən cəhd edin.', 'No order found with this code. Please check the code and try again.', 'Заказ с таким кодом не найден. Проверьте код и попробуйте снова.'],
        'trk.device'    => ['Texnika', 'Device', 'Устройство'],
        'trk.received'  => ['Qəbul tarixi', 'Received on', 'Дата приёма'],
        'trk.problem'   => ['Problem', 'Problem', 'Проблема'],
        'trk.services'  => ['Göstərilən xidmətlər', 'Services performed', 'Выполненные работы'],
        'trk.parts'     => ['Dəyişdirilən detallar', 'Replaced parts', 'Заменённые детали'],
        'trk.cost'      => ['Ümumi xərc', 'Total cost', 'Общая стоимость'],
        'trk.delivered' => ['Təhvil tarixi', 'Handed over on', 'Дата выдачи'],
        'trk.customer'  => ['Müştəri', 'Customer', 'Клиент'],
        'trk.status'    => ['Status', 'Status', 'Статус'],
        'trk.reason'    => ['Gözləmə səbəbi', 'Reason for hold', 'Причина ожидания'],
        'trk.history'   => ['Status tarixçəsi', 'Status history', 'История статусов'],
        'trk.limit'     => ['Çox sayda sorğu göndərildi. Bir neçə dəqiqə sonra yenidən cəhd edin.', 'Too many requests. Please try again in a few minutes.', 'Слишком много запросов. Попробуйте через несколько минут.'],
        'form.ok'       => ['Sorğunuz qəbul edildi! Tezliklə sizinlə əlaqə saxlayacağıq.', 'Your request has been received! We will contact you shortly.', 'Ваш запрос принят! Мы скоро свяжемся с вами.'],
        'form.err'      => ['Zəhmət olmasa adınızı, telefon nömrənizi və problemi yazın.', 'Please enter your name, phone number and the problem.', 'Пожалуйста, укажите имя, номер телефона и проблему.'],
        'form.limit'    => ['Çox sayda sorğu göndərildi. Bir az sonra yenidən cəhd edin.', 'Too many requests. Please try again a little later.', 'Слишком много запросов. Попробуйте чуть позже.'],
    ];
    return $cache = $json;
}

/* Group of a text key -> admin section name. */
function text_groups(): array
{
    return [
        'meta'  => ['SEO (title / description)', 'SEO (title / description)'],
        'top'   => ['Верхняя панель', 'Üst panel'],
        'nav'   => ['Меню', 'Menyu'],
        'cta'   => ['Кнопки и призывы', 'Düymələr və çağırışlar'],
        'hero'  => ['Слайдер (подписи)', 'Slayder (yazılar)'],
        'trk'   => ['Отслеживание', 'İzləmə'],
        'st'    => ['Статусы', 'Statuslar'],
        'about' => ['О нас', 'Haqqımızda'],
        'dev'   => ['Устройства', 'Cihazlar'],
        'svc'   => ['Блок «Услуги»', '«Xidmətlər» bölməsi'],
        'svs'   => ['Бегущая строка услуг', 'Xidmətlər lenti'],
        'prt'   => ['Партнёры', 'Əməkdaşlar'],
        'price' => ['Запрос цены', 'Qiymət sorğusu'],
        'form'  => ['Формы', 'Formalar'],
        'ft'    => ['Подвал (footer)', 'Footer'],
        'alt'   => ['Подписи к изображениям (alt)', 'Şəkil alt mətnləri'],
    ];
}

function seed_slides(): array
{
    $h = json_decode((string) file_get_contents(__DIR__ . '/seed/slides.json'), true) ?: [];
    return $h;
}

function seed_partners(): array
{
    return [
        ['store.az', '2019/12/part-05-1.jpg'], ['Webline.az', '2019/12/part-07-1.jpg'], ['avtoehtiyat.com', '2022/01/p-01.jpg'],
        ['ADDA Project', '2022/01/p-02.jpg'], ['Hybrid Life', '2022/01/p-03.jpg'], ['Tax Advisory', '2022/01/p-04.jpg'],
        ['kuryer.net', '2022/01/p-05.jpg'], ['wagon.az', '2022/01/p-06.jpg'], ['faster.az', '2022/01/p-07.jpg'],
    ];
}

function seed_services(): array
{
    return json_decode((string) file_get_contents(__DIR__ . '/seed/services.json'), true) ?: [];
}

/* Inserts everything that is missing. Safe to run again: existing rows are kept. */
function seed_all(): void
{
    foreach (seed_settings() as $k => $v) {
        if (!val('SELECT COUNT(*) FROM settings WHERE skey = ?', [$k])) insert('settings', ['skey' => $k, 'value' => $v]);
    }

    $groups = array_keys(text_groups());
    $i = 0;
    foreach (seed_texts() as $key => [$az, $en, $ru]) {
        $i++;
        if (val('SELECT COUNT(*) FROM texts WHERE tkey = ?', [$key])) continue;
        $g = explode('.', $key)[0];
        insert('texts', ['tkey' => $key, 'grp' => in_array($g, $groups, true) ? $g : 'other', 'sort' => $i, 'az' => $az, 'en' => $en, 'ru' => $ru]);
    }

    if (!val('SELECT COUNT(*) FROM slides')) {
        foreach (seed_slides() as $n => $s) {
            $s += ['sort' => $n + 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()];
            insert('slides', $s);
        }
    }

    if (!val('SELECT COUNT(*) FROM services')) {
        foreach (seed_services() as $n => $s) {
            $s += ['sort' => $n + 1, 'is_active' => 1, 'show_home' => 1, 'created_at' => now(), 'updated_at' => now()];
            insert('services', $s);
        }
    }

    if (!val('SELECT COUNT(*) FROM partners')) {
        foreach (seed_partners() as $n => [$name, $img]) {
            insert('partners', ['name' => $name, 'logo' => OLD_UPLOADS . $img, 'url' => '', 'sort' => $n + 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()]);
        }
    }
}
