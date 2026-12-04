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
        'about_img1'    => OLD_UPLOADS . '2025/08/repair-1.jpg',
        'about_img2'    => OLD_UPLOADS . '2025/08/terma-1.jpg',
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
        'trk.updated'   => ['Son yenilənmə', 'Last updated', 'Обновлено'],
        'trk.details'   => ['Təmir məlumatları', 'Repair details', 'Детали ремонта'],
        'trk.nfTitle'   => ['Sifariş tapılmadı', 'Order not found', 'Заказ не найден'],
        'trk.ask'       => ['Sifarişlə bağlı sualınız var?', 'Questions about your order?', 'Есть вопросы по заказу?'],
        'trk.askText'   => ['İzləmə kodunu göstərərək bizə yazın və ya zəng edin.', 'Message or call us and mention your tracking code.', 'Напишите или позвоните нам, указав код отслеживания.'],
        'trk.waMsg'     => ['Salam! Sifarişimlə bağlı yazıram. İzləmə kodu: {code}', 'Hello! I am writing about my order. Tracking code: {code}', 'Здравствуйте! Пишу по поводу заказа. Код отслеживания: {code}'],

        // SEO for the inner pages
        'meta.about'        => ['Haqqımızda — ALOMaster.com', 'About us — ALOMaster.com', 'О нас — ALOMaster.com'],
        'meta.aboutDesc'    => ['ALOMaster.com rəsmi və peşəkar servis mərkəzlərini birləşdirən onlayn texniki xidmət platformasıdır: şəffaf qiymət, onlayn izləmə, ünvandan təhvil və çatdırılma.', 'ALOMaster.com is an online technical service platform uniting official and professional service centers: transparent pricing, online tracking, pickup and delivery.', 'ALOMaster.com — онлайн-платформа технического сервиса, объединяющая официальные и профессиональные сервисные центры: прозрачные цены, онлайн-отслеживание, забор и доставка техники.'],
        'meta.services'     => ['Xidmətlər — kompüter və noutbuk təmiri | ALOMaster.com', 'Services — computer & laptop repair | ALOMaster.com', 'Услуги — ремонт компьютеров и ноутбуков | ALOMaster.com'],
        'meta.servicesDesc' => ['Diaqnostika, format və proqramlar, ehtiyat hissələrinin dəyişdirilməsi, termal pasta, batareya, SSD, data recovery, şəbəkə və PC Build — ALOMaster.com xidmətləri.', 'Diagnostics, OS and software setup, parts replacement, thermal paste, batteries, SSD upgrades, data recovery, networking and custom PC builds — ALOMaster.com services.', 'Диагностика, установка ОС и программ, замена комплектующих, термопаста, батареи, SSD, восстановление данных, сети и сборка ПК — услуги ALOMaster.com.'],
        'meta.tracking'     => ['Sifarişin izlənməsi — ALOMaster.com', 'Order tracking — ALOMaster.com', 'Отслеживание заказа — ALOMaster.com'],
        'meta.trackingDesc' => ['İzləmə kodunu daxil edin və cihazınızın təmir statusunu, görülən işləri və qiyməti onlayn yoxlayın.', 'Enter your tracking code to check your device’s repair status, the work done and the cost online.', 'Введите код отслеживания и проверьте онлайн статус ремонта, выполненные работы и стоимость.'],
        'meta.partners'     => ['Əməkdaşlar — ALOMaster.com', 'Partners — ALOMaster.com', 'Партнёры — ALOMaster.com'],
        'meta.partnersDesc' => ['ALOMaster.com ilə əməkdaşlıq edən və bizə etibar edən şirkətlər.', 'Companies that work with ALOMaster.com and trust us.', 'Компании, которые сотрудничают с ALOMaster.com и доверяют нам.'],
        'meta.price'        => ['Qiymət sorğusu — ALOMaster.com', 'Get a quote — ALOMaster.com', 'Запрос цены — ALOMaster.com'],
        'meta.priceDesc'    => ['Cihazınızın problemini yazın — diaqnostikadan sonra təmirin qiymətini sizinlə razılaşdıraq.', 'Describe your device’s problem — after diagnostics we agree the repair price with you.', 'Опишите проблему устройства — после диагностики мы согласуем с вами стоимость ремонта.'],
        'meta.contact'      => ['Əlaqə — ALOMaster.com', 'Contact — ALOMaster.com', 'Контакты — ALOMaster.com'],
        'meta.contactDesc'  => ['ALOMaster.com ilə əlaqə: telefon, WhatsApp, e-mail və iş saatları.', 'Contact ALOMaster.com: phone, WhatsApp, e-mail and working hours.', 'Контакты ALOMaster.com: телефон, WhatsApp, e-mail и часы работы.'],
        'meta.404'          => ['Səhifə tapılmadı — ALOMaster.com', 'Page not found — ALOMaster.com', 'Страница не найдена — ALOMaster.com'],

        // inner pages
        'pg.servicesLead'   => ['Diaqnostikadan fərdi kompüter yığımına qədər — kompüter və noutbukunuz üçün bütün texniki xidmətlər bir yerdə.', 'From diagnostics to custom PC builds — every technical service for your computer and laptop in one place.', 'От диагностики до сборки ПК на заказ — все технические услуги для вашего компьютера и ноутбука в одном месте.'],
        'pg.svcAsk'         => ['Qiymətini öyrən', 'Ask the price', 'Узнать цену'],
        'pg.how'            => ['Onlayn izləmə necə işləyir?', 'How does online tracking work?', 'Как работает онлайн-отслеживание?'],
        'pg.how1t'          => ['Cihazı təhvil verin', 'Hand over your device', 'Сдайте устройство'],
        'pg.how1'           => ['Cihaz rəsmi təhvil-təslim aktı ilə qəbul edilir və sizə fərdi izləmə kodu verilir.', 'The device is accepted with an official handover certificate and you get a personal tracking code.', 'Устройство принимается по официальному акту приёма-передачи, и вы получаете личный код отслеживания.'],
        'pg.how2t'          => ['Kodu daxil edin', 'Enter the code', 'Введите код'],
        'pg.how2'           => ['Kodu aktda və ya WhatsApp mesajında tapın və saytdakı izləmə xanasına yazın.', 'Find the code on the certificate or in our WhatsApp message and enter it in the tracking field.', 'Найдите код в акте или в нашем сообщении в WhatsApp и введите его в поле отслеживания.'],
        'pg.how3t'          => ['Statusu izləyin', 'Follow the status', 'Следите за статусом'],
        'pg.how3'           => ['Diaqnostika, təmir mərhələsi, görülən işlər və qiymət — hamısı real vaxtda görünür.', 'Diagnostics, repair stage, work done and the price — all visible in real time.', 'Диагностика, этап ремонта, выполненные работы и стоимость — всё видно в реальном времени.'],
        'pg.partnersLead'   => ['ALOMaster.com ilə əməkdaşlıq edən və bizə etibar edən şirkətlər.', 'Companies that work with ALOMaster.com and trust us.', 'Компании, которые сотрудничают с ALOMaster.com и доверяют нам.'],
        'pg.partnersCta'    => ['Şirkətinizə texniki dəstək lazımdır?', 'Does your company need technical support?', 'Вашей компании нужна техническая поддержка?'],
        'pg.partnersCtaText' => ['Ofis kompüterlərinin, şəbəkənin və printerlərin xidmətini öz üzərimizə götürürük. Şərtləri razılaşdırmaq üçün bizə yazın.', 'We take care of office computers, networks and printers. Write to us to agree the terms.', 'Берём на себя обслуживание офисных компьютеров, сети и принтеров. Напишите нам, чтобы обсудить условия.'],
        'pg.visit'          => ['Sayta keç', 'Visit website', 'Перейти на сайт'],
        'pg.next'           => ['Sonra nə olur?', 'What happens next?', 'Что дальше?'],
        'pg.next1'          => ['Sorğunuzu alırıq və qısa zamanda sizinlə əlaqə saxlayırıq.', 'We receive your request and contact you shortly.', 'Мы получаем ваш запрос и вскоре связываемся с вами.'],
        'pg.next2'          => ['Diaqnostikadan sonra problemin səbəbi və dəqiq qiymət sizinlə razılaşdırılır.', 'After diagnostics we agree the cause of the problem and the exact price with you.', 'После диагностики согласовываем с вами причину проблемы и точную стоимость.'],
        'pg.next3'          => ['Təmirə yalnız sizin təsdiqinizdən sonra başlanılır, statusu isə onlayn izləyirsiniz.', 'Repair starts only after your approval, and you follow the status online.', 'Ремонт начинается только после вашего согласия, а статус вы отслеживаете онлайн.'],
        'pg.contactTitle'   => ['Bizimlə əlaqə', 'Contact us', 'Свяжитесь с нами'],
        'pg.contactLead'    => ['Zəng edin, WhatsApp-a yazın və ya formanı doldurun — sizə tezliklə cavab verəcəyik.', 'Call us, message us on WhatsApp or fill in the form — we will get back to you shortly.', 'Позвоните, напишите в WhatsApp или заполните форму — мы скоро ответим.'],
        'pg.address'        => ['Ünvan', 'Address', 'Адрес'],
        'pg.social'         => ['Bizi izləyin', 'Follow us', 'Мы в соцсетях'],
        'pg.writeUs'        => ['Bizə yazın', 'Write to us', 'Напишите нам'],
        'pg.waFast'         => ['Ən sürətli cavab', 'Fastest reply', 'Самый быстрый ответ'],
        'pg.404'            => ['Səhifə tapılmadı', 'Page not found', 'Страница не найдена'],
        'pg.404text'        => ['Axtardığınız səhifə silinib və ya ünvan səhv yazılıb.', 'The page you are looking for has been removed or the address is wrong.', 'Страница, которую вы ищете, удалена или адрес указан неверно.'],
        'pg.toHome'         => ['Ana səhifəyə qayıt', 'Back to home', 'На главную'],
        'pg.sending'        => ['Göndərilir…', 'Sending…', 'Отправка…'],
        'pg.netErr'         => ['Bağlantı xətası. Yenidən cəhd edin və ya WhatsApp-a yazın.', 'Connection error. Please try again or message us on WhatsApp.', 'Ошибка соединения. Попробуйте ещё раз или напишите в WhatsApp.'],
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
        'pg'    => ['Внутренние страницы', 'Daxili səhifələr'],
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

/* Adds settings and site texts that appeared in a newer version of the code. Existing values are never touched. */
function seed_missing_keys(): void
{
    $have = array_flip(array_column(rows('SELECT skey FROM settings'), 'skey'));
    foreach (seed_settings() as $k => $v) {
        if (!isset($have[$k])) insert('settings', ['skey' => $k, 'value' => $v]);
    }

    $have = array_flip(array_column(rows('SELECT tkey FROM texts'), 'tkey'));
    $groups = array_keys(text_groups());
    $i = 0;
    foreach (seed_texts() as $key => [$az, $en, $ru]) {
        $i++;
        if (isset($have[$key])) continue;
        $g = explode('.', $key)[0];
        insert('texts', ['tkey' => $key, 'grp' => in_array($g, $groups, true) ? $g : 'other', 'sort' => $i, 'az' => $az, 'en' => $en, 'ru' => $ru]);
    }
}

/* Inserts everything that is missing. Safe to run again: existing rows are kept. */
function seed_all(): void
{
    seed_missing_keys();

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
