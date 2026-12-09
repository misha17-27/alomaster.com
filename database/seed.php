<?php
/*
 * Initial content (from ALOMaster.docx and the design prototypes).
 * Default pictures are files in public/assets/img (taken from the old WordPress site); the admin can replace them.
 * Service body format: one line = one bullet, "Title: text".
 */

/* Old WordPress upload => the same picture in public/assets/img. */
const OLD_IMAGES = [
    '2019/11/gggu.png'             => 'assets/img/logo.png',
    '2019/12/cropped-a-192x192.png' => 'assets/img/favicon.png',
    '2025/08/repair-1.jpg'         => 'assets/img/about-1.jpg',
    '2025/08/terma-1.jpg'          => 'assets/img/about-2.jpg',
    '2025/08/PC-Laptop-Repair.jpg' => 'assets/img/slides/slide-1.jpg',
    '2025/08/helpdesk-1.jpg'       => 'assets/img/slides/slide-2.jpg',
    '2025/08/ram-1.jpg'            => 'assets/img/slides/slide-3.jpg',
    '2019/12/part-05-1.jpg'        => 'assets/img/partners/store-az.jpg',
    '2019/12/part-07-1.jpg'        => 'assets/img/partners/webline-az.jpg',
    '2022/01/p-01.jpg'             => 'assets/img/partners/avtoehtiyat-com.jpg',
    '2022/01/p-02.jpg'             => 'assets/img/partners/adda-project.jpg',
    '2022/01/p-03.jpg'             => 'assets/img/partners/hybrid-life.jpg',
    '2022/01/p-04.jpg'             => 'assets/img/partners/tax-advisory.jpg',
    '2022/01/p-05.jpg'             => 'assets/img/partners/kuryer-net.jpg',
    '2022/01/p-06.jpg'             => 'assets/img/partners/wagon-az.jpg',
    '2022/01/p-07.jpg'             => 'assets/img/partners/faster-az.jpg',
];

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
        'about_img1'    => 'assets/img/about-1.webp',
        'about_img2'    => 'assets/img/about-2.webp',
        'logo'          => 'assets/img/logo.png',
        'logo_light'    => '',
        'favicon'       => 'assets/img/favicon.png',
        'og_image'      => '',
        'order_prefix'  => 'ALM-',
        'wa_order_text' => "Salam, {name}! {device} cihazınız ALOMaster.com servisinə qəbul edildi.
İzləmə kodu: {code}
Status: {status}
Onlayn izləmək üçün: {link}",
        'notify_email'  => 'info@alomaster.com',
        // Admin → Mail (SMTP): empty server = the hosting's mail() function
        'smtp_host'      => '',
        'smtp_port'      => '465',
        'smtp_secure'    => 'ssl',
        'smtp_user'      => '',
        'smtp_pass'      => '',
        'mail_from'      => '',
        'mail_from_name' => 'ALOMaster.com',
        // Admin → Security: Cloudflare Turnstile (empty = taken from config/config.php)
        'turnstile_site'   => '',
        'turnstile_secret' => '',
        'head_code'     => '',
        'body_code'     => '',
    ];
}

/*
 * Built-in texts whose wording was improved: key => the old [az, en, ru]. upgrade_content() gives the new wording
 * to a row that still holds the old one; texts changed in the admin stay as they are.
 */
const TEXT_REWORDED = [
    'meta.title' => ['ALOMaster.com — Kompüter və noutbuk təmiri, onlayn izləmə', 'ALOMaster.com — Computer & laptop repair with online tracking', 'ALOMaster.com — Ремонт компьютеров и ноутбуков с онлайн-отслеживанием'],
    'meta.desc1' => ['ALOMaster.com — rəsmi və peşəkar servis mərkəzlərini birləşdirən onlayn texniki xidmət platforması. Kompüter, noutbuk, planşet, monitor və printer təmiri, təmirin onlayn izlənməsi.', 'ALOMaster.com is an online technical service platform uniting official and professional service centers. Computer, laptop, tablet, monitor and printer repair with online repair tracking.', 'ALOMaster.com — онлайн-платформа технического сервиса, объединяющая официальные и профессиональные сервисные центры. Ремонт компьютеров, ноутбуков, планшетов, мониторов и принтеров с онлайн-отслеживанием.'],
    'meta.about' => ['Haqqımızda — ALOMaster.com', 'About us — ALOMaster.com', 'О нас — ALOMaster.com'],
    'meta.aboutDesc' => ['ALOMaster.com rəsmi və peşəkar servis mərkəzlərini birləşdirən onlayn texniki xidmət platformasıdır: şəffaf qiymət, onlayn izləmə, ünvandan təhvil və çatdırılma.', 'ALOMaster.com is an online technical service platform uniting official and professional service centers: transparent pricing, online tracking, pickup and delivery.', 'ALOMaster.com — онлайн-платформа технического сервиса, объединяющая официальные и профессиональные сервисные центры: прозрачные цены, онлайн-отслеживание, забор и доставка техники.'],
    'meta.servicesDesc' => ['Diaqnostika, format və proqramlar, ehtiyat hissələrinin dəyişdirilməsi, termal pasta, batareya, SSD, data recovery, şəbəkə və PC Build — ALOMaster.com xidmətləri.', 'Diagnostics, OS and software setup, parts replacement, thermal paste, batteries, SSD upgrades, data recovery, networking and custom PC builds — ALOMaster.com services.', 'Диагностика, установка ОС и программ, замена комплектующих, термопаста, батареи, SSD, восстановление данных, сети и сборка ПК — услуги ALOMaster.com.'],
    'meta.tracking' => ['Sifarişin izlənməsi — ALOMaster.com', 'Order tracking — ALOMaster.com', 'Отслеживание заказа — ALOMaster.com'],
    'meta.trackingDesc' => ['İzləmə kodunu daxil edin və cihazınızın təmir statusunu, görülən işləri və qiyməti onlayn yoxlayın.', 'Enter your tracking code to check your device’s repair status, the work done and the cost online.', 'Введите код отслеживания и проверьте онлайн статус ремонта, выполненные работы и стоимость.'],
    'meta.partners' => ['Əməkdaşlar — ALOMaster.com', 'Partners — ALOMaster.com', 'Партнёры — ALOMaster.com'],
    'meta.partnersDesc' => ['ALOMaster.com ilə əməkdaşlıq edən və bizə etibar edən şirkətlər.', 'Companies that work with ALOMaster.com and trust us.', 'Компании, которые сотрудничают с ALOMaster.com и доверяют нам.'],
    'meta.price' => ['Qiymət sorğusu — ALOMaster.com', 'Get a quote — ALOMaster.com', 'Запрос цены — ALOMaster.com'],
    'meta.priceDesc' => ['Cihazınızın problemini yazın — diaqnostikadan sonra təmirin qiymətini sizinlə razılaşdıraq.', 'Describe your device’s problem — after diagnostics we agree the repair price with you.', 'Опишите проблему устройства — после диагностики мы согласуем с вами стоимость ремонта.'],
    'meta.contact' => ['Əlaqə — ALOMaster.com', 'Contact — ALOMaster.com', 'Контакты — ALOMaster.com'],
    'meta.contactDesc' => ['ALOMaster.com ilə əlaqə: telefon, WhatsApp, e-mail və iş saatları.', 'Contact ALOMaster.com: phone, WhatsApp, e-mail and working hours.', 'Контакты ALOMaster.com: телефон, WhatsApp, e-mail и часы работы.'],
];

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
        'form.captcha'  => ['Zəhmət olmasa, robot olmadığınızı təsdiqləyin və yenidən göndərin.', 'Please confirm that you are not a robot and send again.', 'Подтвердите, что вы не робот, и отправьте ещё раз.'],
        'trk.updated'   => ['Son yenilənmə', 'Last updated', 'Обновлено'],
        'trk.details'   => ['Təmir məlumatları', 'Repair details', 'Детали ремонта'],
        'trk.nfTitle'   => ['Sifariş tapılmadı', 'Order not found', 'Заказ не найден'],
        'trk.ask'       => ['Sifarişlə bağlı sualınız var?', 'Questions about your order?', 'Есть вопросы по заказу?'],
        'trk.askText'   => ['İzləmə kodunu göstərərək bizə yazın və ya zəng edin.', 'Message or call us and mention your tracking code.', 'Напишите или позвоните нам, указав код отслеживания.'],
        'trk.waMsg'     => ['Salam! Sifarişimlə bağlı yazıram. İzləmə kodu: {code}', 'Hello! I am writing about my order. Tracking code: {code}', 'Здравствуйте! Пишу по поводу заказа. Код отслеживания: {code}'],

        // letters to the customer about the order (Admin → Orders); below the text the letter lists code, device, status, cost and the tracking link
        'mail.newSubj'    => ['Cihazınız qəbul edildi — izləmə kodu {code}', 'Your device has been received — tracking code {code}', 'Ваше устройство принято — код отслеживания {code}'],
        'mail.newText'    => ["Salam, {name}!\n\n{device} cihazınız ALOMaster.com servisinə qəbul edildi. Təmirin gedişatını aşağıdakı izləmə kodu ilə istənilən an onlayn yoxlaya bilərsiniz.",
                              "Hello, {name}!\n\nYour {device} has been received at the ALOMaster.com service. You can check the repair progress online at any time with the tracking code below.",
                              "Здравствуйте, {name}!\n\nВаше устройство {device} принято в сервис ALOMaster.com. Ход ремонта можно в любой момент проверить онлайн по коду отслеживания ниже."],
        'mail.statusSubj' => ['Sifariş {code}: {status}', 'Order {code}: {status}', 'Заказ {code}: {status}'],
        'mail.statusText' => ["Salam, {name}!\n\n{device} cihazınızın təmir statusu yeniləndi: {status}.",
                              "Hello, {name}!\n\nThe repair status of your {device} has been updated: {status}.",
                              "Здравствуйте, {name}!\n\nСтатус ремонта вашего устройства {device} изменился: {status}."],
        'mail.link'       => ['Təmirin gedişatını onlayn izləyin:', 'Follow your repair online:', 'Следите за ремонтом онлайн:'],
        'mail.sign'       => ["Sualınız olarsa, bu məktuba cavab yazın və ya bizə zəng edin.\n\nHörmətlə,\nALOMaster.com komandası",
                              "If you have any questions, reply to this e-mail or give us a call.\n\nBest regards,\nThe ALOMaster.com team",
                              "Если у вас есть вопросы, ответьте на это письмо или позвоните нам.\n\nС уважением,\nкоманда ALOMaster.com"],

        // footer credit (site_credit()): the part in <1>…</1> is the link; EN and RU are empty, so they show the AZ text
        'ft.credit'    => ['Site by <1>Webline</1>', '', ''],
        'ft.creditUrl' => ['https://thewebline.com', '', ''],

        // SEO for the inner pages
        'meta.about'        => ['Haqqımızda — texniki xidmət platforması | ALOMaster.com', 'About us — online tech repair platform | ALOMaster.com', 'О нас — онлайн-платформа ремонта техники | ALOMaster.com'],
        'meta.aboutDesc'    => ['ALOMaster.com rəsmi və peşəkar servis mərkəzlərini birləşdirir: şəffaf qiymət, təmirin onlayn izlənməsi, ünvandan təhvil alma və çatdırılma.', 'ALOMaster.com unites official and professional service centers: transparent prices, online repair tracking, pickup and delivery to your door.', 'ALOMaster.com объединяет официальные и профессиональные сервисные центры: прозрачные цены, онлайн-отслеживание, забор и доставка техники.'],
        'meta.services'     => ['Xidmətlər — kompüter və noutbuk təmiri | ALOMaster.com', 'Services — computer & laptop repair | ALOMaster.com', 'Услуги — ремонт компьютеров и ноутбуков | ALOMaster.com'],
        'meta.servicesDesc' => ['Diaqnostika, format və proqramlar, hissələrin dəyişdirilməsi, termal pasta, batareya, SSD, data recovery, şəbəkə və PC Build — ALOMaster.com.', 'Diagnostics, OS and software setup, parts replacement, thermal paste, batteries, SSD upgrades, data recovery, networking and custom PC builds.', 'Диагностика, установка ОС и программ, замена комплектующих, термопаста, батареи, SSD, восстановление данных, сети и сборка ПК — услуги ALOMaster.com.'],
        'meta.tracking'     => ['Təmirin onlayn izlənməsi — sifariş statusu | ALOMaster.com', 'Track your repair online — order status | ALOMaster.com', 'Отслеживание ремонта онлайн — статус заказа | ALOMaster.com'],
        'meta.trackingDesc' => ['İzləmə kodunu daxil edin və cihazınızın təmir statusunu, görülən işləri, dəyişdirilən hissələri və yekun qiyməti onlayn yoxlayın.', 'Enter your tracking code to check your device’s repair status, the work done, replaced parts and the final cost online at any time.', 'Введите код отслеживания и проверьте онлайн статус ремонта, выполненные работы, заменённые детали и итоговую стоимость.'],
        'meta.partners'     => ['Əməkdaşlar — tərəfdaş şirkətlər | ALOMaster.com', 'Partners — companies we work with | ALOMaster.com', 'Партнёры — компании, с которыми мы работаем | ALOMaster.com'],
        'meta.partnersDesc' => ['ALOMaster.com ilə əməkdaşlıq edən və bizə etibar edən şirkətlər. Tərəfdaşlarımızla tanış olun və onların saytlarına keçid edin.', 'Companies that work with ALOMaster.com and trust us. Meet our partners and visit their websites to learn more about them.', 'Компании, которые сотрудничают с ALOMaster.com и доверяют нам. Познакомьтесь с нашими партнёрами и перейдите на их сайты.'],
        'meta.price'        => ['Təmirin qiymətini öyrənin — qiymət sorğusu | ALOMaster.com', 'Get a repair quote — price request | ALOMaster.com', 'Узнать стоимость ремонта — запрос цены | ALOMaster.com'],
        'meta.priceDesc'    => ['Cihazınızın problemini yazın: diaqnostikadan sonra təmirin qiymətini sizinlə razılaşdırırıq. Kompüter, noutbuk, planşet və printer təmiri.', 'Describe your device’s problem: after diagnostics we agree the repair price with you. Computer, laptop, tablet, monitor and printer repair.', 'Опишите проблему устройства: после диагностики мы согласуем с вами стоимость ремонта. Ремонт компьютеров, ноутбуков, планшетов и принтеров.'],
        'meta.contact'      => ['Əlaqə — telefon, WhatsApp və iş saatları | ALOMaster.com', 'Contact us — phone, WhatsApp, hours | ALOMaster.com', 'Контакты — телефон, WhatsApp, часы работы | ALOMaster.com'],
        'meta.contactDesc'  => ['ALOMaster.com ilə əlaqə: telefon, WhatsApp, e-mail və iş saatları. Kompüter, noutbuk və digər texnikanın təmiri üçün bizə yazın.', 'Contact ALOMaster.com by phone, WhatsApp or e-mail and see our working hours. Write or call us about computer and laptop repair.', 'Свяжитесь с ALOMaster.com по телефону, в WhatsApp или по e-mail. Напишите или позвоните нам по ремонту компьютеров и ноутбуков.'],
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
        'meta'  => ['SEO (title / description)', 'SEO (title / description)', 'SEO (title / description)'],
        'top'   => ['Верхняя панель', 'Üst panel', 'Top bar'],
        'nav'   => ['Меню', 'Menyu', 'Menu'],
        'cta'   => ['Кнопки и призывы', 'Düymələr və çağırışlar', 'Buttons and calls to action'],
        'hero'  => ['Слайдер (подписи)', 'Slayder (yazılar)', 'Slider (captions)'],
        'trk'   => ['Отслеживание', 'İzləmə', 'Tracking'],
        'st'    => ['Статусы', 'Statuslar', 'Statuses'],
        'about' => ['О нас', 'Haqqımızda', 'About us'],
        'dev'   => ['Устройства', 'Cihazlar', 'Devices'],
        'svc'   => ['Блок «Услуги»', '«Xidmətlər» bölməsi', '“Services” block'],
        'svs'   => ['Бегущая строка услуг', 'Xidmətlər lenti', 'Services ticker'],
        'prt'   => ['Партнёры', 'Əməkdaşlar', 'Partners'],
        'price' => ['Запрос цены', 'Qiymət sorğusu', 'Price request'],
        'form'  => ['Формы', 'Formalar', 'Forms'],
        'pg'    => ['Внутренние страницы', 'Daxili səhifələr', 'Inner pages'],
        'ft'    => ['Подвал (footer)', 'Footer', 'Footer'],
        'alt'   => ['Подписи к изображениям (alt)', 'Şəkil alt mətnləri', 'Image captions (alt)'],
        'mail'  => ['Письма клиенту о заказе', 'Müştəriyə sifariş məktubları', 'Order letters to the customer'],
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
        ['store.az', 'store-az'], ['Webline.az', 'webline-az'], ['avtoehtiyat.com', 'avtoehtiyat-com'],
        ['ADDA Project', 'adda-project'], ['Hybrid Life', 'hybrid-life'], ['Tax Advisory', 'tax-advisory'],
        ['kuryer.net', 'kuryer-net'], ['wagon.az', 'wagon-az'], ['faster.az', 'faster-az'],
    ];
}

function seed_services(): array
{
    return json_decode((string) file_get_contents(__DIR__ . '/seed/services.json'), true) ?: [];
}

/* Adds settings and site texts that appeared in a newer version of the code. Existing values are never touched. */
function seed_missing_keys(): void
{
    update_schema();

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

    migrate_old_images();
    upgrade_content();
}

/*
 * One-time upgrade of the content after a code update (setting content_rev): built-in texts get their improved
 * wording, built-in pictures their lighter WebP twins. Whatever was changed in the admin stays as it is.
 */
function upgrade_content(): void
{
    if (setting('content_rev') === CONTENT_REV) return;
    foreach (TEXT_REWORDED as $key => $old) {
        $new = seed_texts()[$key] ?? null;
        $r = row('SELECT id, az, en, ru FROM texts WHERE tkey = ?', [$key]);
        if (!$new || !$r) continue;
        $upd = [];
        foreach (['az', 'en', 'ru'] as $i => $l) {
            if (trim(str_replace("\r\n", "\n", (string) $r[$l])) === $old[$i] && $new[$i] !== $old[$i]) $upd[$l] = $new[$i];
        }
        if ($upd) update('texts', $upd, (int) $r['id']);
    }
    // assets/img/x.jpg -> assets/img/x.webp when the WebP twin is there (the .jpg stays for old links and link previews)
    $webp = static function (?string $v): ?string {
        if (!preg_match('~^(assets/img/.+)\.(?:jpe?g|png)$~i', (string) $v, $m)) return null;
        return is_file(PUBLIC_DIR . '/' . $m[1] . '.webp') ? $m[1] . '.webp' : null;
    };
    foreach (['about_img1', 'about_img2'] as $k) {
        if ($n = $webp(setting($k))) setting_set($k, $n);
    }
    foreach ([['slides', 'image'], ['partners', 'logo']] as [$table, $col]) {
        foreach (rows("SELECT id, $col FROM $table") as $r) {
            if ($n = $webp($r[$col])) update($table, [$col => $n], (int) $r['id']);
        }
    }
    setting_set('content_rev', CONTENT_REV);
    settings_all(true);
}

/*
 * Sites installed while the pictures still came from the WordPress folder point to
 * https://alomaster.com/wp-content/uploads/…, which no longer exists: switch them to public/assets/img. Runs once.
 */
function migrate_old_images(): void
{
    if (setting('img_migrated') === '1') return;
    $local = static function (?string $v): ?string {
        if (!preg_match('~^(?:https?:)?//(?:www\.)?alomaster\.com/wp-content/uploads/(.+)$~i', trim((string) $v), $m)) return null;
        return OLD_IMAGES[$m[1]] ?? null;
    };
    foreach (rows('SELECT skey, value FROM settings') as $r) {
        if ($new = $local($r['value'])) setting_set($r['skey'], $new);
    }
    if (setting('favicon') === '') setting_set('favicon', 'assets/img/favicon.png');
    foreach (['slides' => 'image', 'partners' => 'logo'] as $table => $col) {
        foreach (rows("SELECT id, $col FROM $table") as $r) {
            if ($new = $local($r[$col])) q("UPDATE $table SET $col = ? WHERE id = ?", [$new, $r['id']]);
        }
    }
    setting_set('img_migrated', '1');
    settings_all(true);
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
            insert('partners', ['name' => $name, 'logo' => "assets/img/partners/$img.webp", 'url' => '', 'sort' => $n + 1, 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()]);
        }
    }
}
