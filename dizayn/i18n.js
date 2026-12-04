/*
 * ALOMaster.com — 3 dil (az / en / ru) üçün prototip lüğəti və dil dəyişdiricisi.
 *
 * Hər açar: [az, en, ru]. "az" mətni səhifədəki mətnlə eyni olmalıdır — skript səhifəni
 * oxuyur, az mətnləri tapır və seçilmiş dilə dəyişir. <1>…</1>, <2>…</2> — başlıqlardakı
 * rəngli/vurğulu hissələr, <br> — sətir keçidi.
 *
 * PHP versiyasında bu açarlar lang/az.php, lang/en.php, lang/ru.php fayllarına köçürüləcək
 * və mətnlər serverdə çap olunacaq (məs. /en/, /ru/ ünvanları + hreflang).
 */
(() => {
  const D = {
    // meta
    'meta.title':  ['ALOMaster.com — Kompüter və noutbuk təmiri, onlayn izləmə', 'ALOMaster.com — Computer & laptop repair with online tracking', 'ALOMaster.com — Ремонт компьютеров и ноутбуков с онлайн-отслеживанием'],
    'meta.desc1':  ['ALOMaster.com — rəsmi və peşəkar servis mərkəzlərini birləşdirən onlayn texniki xidmət platforması. Kompüter, noutbuk, planşet, monitor və printer təmiri, təmirin onlayn izlənməsi.',
                    'ALOMaster.com is an online technical service platform uniting official and professional service centers. Computer, laptop, tablet, monitor and printer repair with online repair tracking.',
                    'ALOMaster.com — онлайн-платформа технического сервиса, объединяющая официальные и профессиональные сервисные центры. Ремонт компьютеров, ноутбуков, планшетов, мониторов и принтеров с онлайн-отслеживанием.'],
    'meta.desc2':  ['ALOMaster.com — rəsmi və peşəkar servis mərkəzlərini birləşdirən onlayn texniki xidmət platforması. Təmirin onlayn izlənməsi, ünvandan təhvil və çatdırılma.',
                    'ALOMaster.com is an online technical service platform uniting official and professional service centers. Online repair tracking, pickup and delivery.',
                    'ALOMaster.com — онлайн-платформа технического сервиса, объединяющая официальные и профессиональные сервисные центры. Онлайн-отслеживание ремонта, забор и доставка.'],
    'meta.desc3':  ['ALOMaster.com — kompüter, noutbuk, planşet, monitor və printer təmiri. Təmirin onlayn izlənməsi, ünvandan təhvil, şəffaf qiymət.',
                    'ALOMaster.com — computer, laptop, tablet, monitor and printer repair. Online repair tracking, pickup from your address, transparent pricing.',
                    'ALOMaster.com — ремонт компьютеров, ноутбуков, планшетов, мониторов и принтеров. Онлайн-отслеживание ремонта, забор с адреса, прозрачная цена.'],

    // topbar / header / nav
    'top.hours':      ['İş saatları: 11:00 – 22:00', 'Working hours: 11:00 – 22:00', 'Часы работы: 11:00 – 22:00'],
    'top.hours2':     ['İş saatları 11:00 – 22:00', 'Working hours 11:00 – 22:00', 'Часы работы 11:00 – 22:00'],
    'top.track':      ['Sifarişi izlə', 'Track order', 'Отследить заказ'],
    'top.track2':     ['Sifarişini izlə →', 'Track your order →', 'Отследить заказ →'],
    'top.wa':         ['WhatsApp dəstəyi', 'WhatsApp support', 'Поддержка в WhatsApp'],
    'nav.home':       ['Ana səhifə', 'Home', 'Главная'],
    'nav.about':      ['Haqqımızda', 'About us', 'О нас'],
    'nav.services':   ['Xidmətlər', 'Services', 'Услуги'],
    'nav.tracking':   ['Sifarişin izlənməsi', 'Order tracking', 'Отслеживание заказа'],
    'nav.tracking2':  ['İzləmə', 'Tracking', 'Отслеживание'],
    'nav.partners':   ['Əməkdaşlar', 'Partners', 'Партнёры'],
    'nav.contact':    ['Əlaqə', 'Contact', 'Контакты'],
    'nav.menu':       ['Menyu', 'Menu', 'Меню'],
    'nav.lang':       ['Dil seçimi', 'Language', 'Язык'],
    'cta.price':      ['Qiymət sorğusu', 'Get a quote', 'Запрос цены'],
    'cta.call':       ['Zəng et', 'Call us', 'Позвонить'],
    'cta.wa':         ['WhatsApp-a yazın', 'Message us on WhatsApp', 'Написать в WhatsApp'],
    'cta.wa2':        ['WhatsApp ilə yazın', 'Message on WhatsApp', 'Написать в WhatsApp'],
    'cta.services':   ['Xidmətlərə bax', 'View services', 'Смотреть услуги'],
    'cta.track':      ['Sifarişini izlə', 'Track your order', 'Отследить заказ'],
    'cta.how':        ['Necə işləyir?', 'How it works', 'Как это работает?'],
    'cta.enterCode':  ['Kodu daxil et', 'Enter code', 'Ввести код'],
    'cta.more':       ['Ətraflı', 'Learn more', 'Подробнее'],

    // hero slides
    'hero.eyebrow1':  ['Kompüter və noutbuk təmiri', 'Computer & laptop repair', 'Ремонт компьютеров и ноутбуков'],
    'hero.title1':    ['Texniki problemlərin <1>şəffaf və sürətli</1> onlayn həlli', '<1>Transparent and fast</1> online solutions to tech problems', '<1>Прозрачное и быстрое</1> онлайн-решение технических проблем'],
    'hero.lead1.v1':  ['Rəsmi və peşəkar servis mərkəzləri vahid rəqəmsal məkanda. Kompüter, noutbuk, planşet, monitor və printerlərin aparat təmiri və proqram təminatı.',
                       'Official and professional service centers in one digital space. Hardware repair and software for computers, laptops, tablets, monitors and printers.',
                       'Официальные и профессиональные сервисные центры в едином цифровом пространстве. Аппаратный ремонт и программное обеспечение для компьютеров, ноутбуков, планшетов, мониторов и принтеров.'],
    'hero.lead1.v2':  ['Rəsmi və peşəkar servis mərkəzlərini vahid rəqəmsal məkanda birləşdiririk — aparat təmirindən proqram təminatına qədər.',
                       'We bring official and professional service centers together in one digital space — from hardware repair to software.',
                       'Мы объединяем официальные и профессиональные сервисные центры в едином цифровом пространстве — от аппаратного ремонта до программ.'],
    'hero.lead1.v3':  ['Rəsmi və peşəkar servis mərkəzləri bir platformada: aparat təmiri, əməliyyat sistemləri və proqramların quraşdırılması.',
                       'Official and professional service centers on one platform: hardware repair, operating system and software installation.',
                       'Официальные и профессиональные сервисные центры на одной платформе: аппаратный ремонт, установка операционных систем и программ.'],
    'hero.devices':   ['Kompüter · Noutbuk · Planşet · Printer', 'Computers · Laptops · Tablets · Printers', 'Компьютеры · Ноутбуки · Планшеты · Принтеры'],
    'hero.eyebrow2':  ['Onlayn izləmə', 'Online tracking', 'Онлайн-отслеживание'],
    'hero.eyebrow2b': ['Real vaxt rejimində', 'In real time', 'В реальном времени'],
    'hero.title2.v1': ['Təmir prosesini onlayn izləyin — <1>tam nəzarət sizdədir</1>', 'Track your repair online — <1>you’re in full control</1>', 'Следите за ремонтом онлайн — <1>полный контроль у вас</1>'],
    'hero.title2.v2': ['Təmir prosesini <1>onlayn izləyin</1>', 'Track your repair <1>online</1>', 'Следите за ремонтом <1>онлайн</1>'],
    'hero.title2.v3': ['“Görəsən düzəldimi?” — <1>artıq sual deyil</1>', '“Is it fixed yet?” — <1>no longer a question</1>', '«Интересно, уже починили?» — <1>больше не вопрос</1>'],
    'hero.lead2.v1':  ['“Görəsən düzəldimi?” sualı ilə gözləməyə ehtiyac yoxdur. Fərdi izləmə kodu ilə cihazınızın statusunu istənilən an real vaxt rejimində yoxlayın.',
                       'No more waiting and wondering “Is it fixed yet?”. Check your device’s status in real time, at any moment, with your personal tracking code.',
                       'Больше не нужно гадать: «Интересно, уже починили?». Проверяйте статус устройства в реальном времени в любой момент по персональному коду отслеживания.'],
    'hero.lead2.v2':  ['Fərdi izləmə kodu ilə cihazınızın statusunu — diaqnostika, təmir mərhələsi və ya təhvilə hazır olması — istənilən an yoxlayın.',
                       'Check your device’s status at any moment with your personal tracking code — diagnostics, repair stage or ready for pickup.',
                       'Проверяйте статус устройства в любой момент по персональному коду — диагностика, этап ремонта или готовность к выдаче.'],
    'hero.lead2.v3':  ['Fərdi izləmə kodu ilə cihazınızın statusunu sayt üzərindən istənilən an real vaxt rejimində izləyin.',
                       'Follow your device’s status on the website in real time, at any moment, with your personal tracking code.',
                       'Следите за статусом устройства на сайте в реальном времени по персональному коду отслеживания.'],
    'hero.eyebrow3':  ['Ünvandan təhvil və çatdırılma', 'Pickup and delivery', 'Забор с адреса и доставка'],
    'hero.title3':    ['Servisə gəlmədən <1>rahat xidmət</1>', 'Hassle-free service <1>without the trip</1>', 'Удобный сервис <1>без поездки в мастерскую</1>'],
    'hero.lead3.v1':  ['Nümayəndəmiz ünvanınıza gələrək cihazı rəsmi təhvil-təslim aktı və izləmə kodu ilə qəbul edir, təmir bitdikdən sonra geri çatdırır.',
                       'Our representative comes to your address, receives the device with an official handover certificate and a tracking code, and brings it back once the repair is done.',
                       'Наш представитель приезжает по вашему адресу, принимает устройство по официальному акту приёма-передачи с кодом отслеживания и возвращает его после ремонта.'],
    'hero.lead3.v2':  ['Nümayəndəmiz cihazı ünvanınızdan rəsmi təhvil-təslim aktı ilə qəbul edir və təmir bitdikdən sonra geri çatdırır.',
                       'Our representative picks up the device from your address with an official handover certificate and brings it back after the repair.',
                       'Наш представитель забирает устройство с вашего адреса по официальному акту приёма-передачи и привозит обратно после ремонта.'],
    'hero.lead3.v3':  ['Nümayəndəmiz cihazı ünvanınızdan rəsmi təhvil-təslim aktı ilə götürür, təmirdən sonra geri gətirir.',
                       'Our representative collects the device from your address with an official handover certificate and returns it after the repair.',
                       'Наш представитель забирает устройство с вашего адреса по официальному акту приёма-передачи и привозит его обратно после ремонта.'],
    'hero.nav1':      ['01 · Təmir', '01 · Repair', '01 · Ремонт'],
    'hero.nav2':      ['02 · Onlayn izləmə', '02 · Online tracking', '02 · Отслеживание'],
    'hero.nav3':      ['03 · Çatdırılma', '03 · Delivery', '03 · Доставка'],
    'hero.slide1':    ['Slayd 1', 'Slide 1', 'Слайд 1'],
    'hero.slide2':    ['Slayd 2', 'Slide 2', 'Слайд 2'],
    'hero.slide3':    ['Slayd 3', 'Slide 3', 'Слайд 3'],
    'hero.prev':      ['Əvvəlki', 'Previous', 'Назад'],
    'hero.next':      ['Növbəti', 'Next', 'Вперёд'],
    'hero.badge':     ['Rəsmi təhvil-təslim aktı', 'Official handover certificate', 'Официальный акт приёма-передачи'],
    'hero.badgeSub':  ['hər cihaz üçün', 'for every device', 'для каждого устройства'],
    'hero.act':       ['Rəsmi akt', 'Official certificate', 'Официальный акт'],
    'hero.actSub':    ['hər təhvildə', 'with every handover', 'при каждой передаче'],
    'hero.ring':      ['ONLAYN İZLƏMƏ • ŞƏFFAF QİYMƏT •', 'ONLINE TRACKING • CLEAR PRICING •', 'ОНЛАЙН-СТАТУС • ЧЕСТНАЯ ЦЕНА •'],
    'hero.sampleDev': ['HP Pavilion 15 · Ekran dəyişimi', 'HP Pavilion 15 · Screen replacement', 'HP Pavilion 15 · Замена экрана'],
    'hero.sample':    ['Nümunə', 'Example', 'Пример'],
    'hero.now':       ['indi', 'now', 'сейчас'],

    // tracking
    'trk.code':       ['İzləmə kodu', 'Tracking code', 'Код отслеживания'],
    'trk.title':      ['Sifarişinizi onlayn izləyin', 'Track your order online', 'Отслеживайте заказ онлайн'],
    'trk.title3':     ['Cihazınız hansı mərhələdədir?', 'What stage is your device at?', 'На каком этапе ваше устройство?'],
    'trk.text':       ['Cihazı təhvil verərkən sizə verilən izləmə kodunu daxil edin.', 'Enter the tracking code you received when handing over your device.', 'Введите код отслеживания, который вы получили при сдаче устройства.'],
    'trk.text2':      ['Təhvil aktındakı izləmə kodunu daxil edin', 'Enter the tracking code from your handover certificate', 'Введите код из акта приёма-передачи'],
    'trk.text3':      ['Təhvil-təslim aktındakı izləmə kodunu daxil edin.', 'Enter the tracking code from your handover certificate.', 'Введите код отслеживания из акта приёма-передачи.'],
    'trk.ph':         ['İzləmə kodu, məs: ALM-24817', 'Tracking code, e.g. ALM-24817', 'Код отслеживания, напр.: ALM-24817'],
    'trk.btn':        ['Yoxla', 'Check', 'Проверить'],
    'trk.btn3':       ['Statusu yoxla', 'Check status', 'Проверить статус'],
    'trk.statuses':   ['Statuslar:', 'Statuses:', 'Статусы:'],
    'trk.statuses3':  ['Mümkün statuslar', 'Possible statuses', 'Возможные статусы'],
    'st.received':    ['Qəbul edilib', 'Received', 'Принят'],
    'st.repair':      ['Təmirdədir', 'In repair', 'В ремонте'],
    'st.waiting':     ['Gözləmədə', 'On hold', 'В ожидании'],
    'st.returned':    ['Geri qaytarılıb', 'Returned', 'Возвращён'],
    'st.delivered':   ['Təhvil verilib', 'Handed over', 'Выдан'],
    'trk.sub':        ['Sifarişin izlənməsi', 'Order tracking', 'Отслеживание заказа'],

    // about
    'about.title':    ['ALOMaster.com – Haqqımızda', 'ALOMaster.com – About us', 'ALOMaster.com – О нас'],
    'about.text':     ['ALOMaster.com rəsmi və peşəkar servis mərkəzlərini vahid rəqəmsal məkanda birləşdirən müasir onlayn texniki xidmət platformasıdır. Kompüter, noutbuk, planşet, monitor və printerlərin həm aparat təmirini, həm də əməliyyat sistemləri və proqramların quraşdırılmasını sürətli və etibarlı şəkildə həyata keçiririk.',
                       'ALOMaster.com is a modern online technical service platform that brings official and professional service centers together in one digital space. We quickly and reliably handle both hardware repair and the installation of operating systems and software for computers, laptops, tablets, monitors and printers.',
                       'ALOMaster.com — современная онлайн-платформа технического сервиса, объединяющая официальные и профессиональные сервисные центры в едином цифровом пространстве. Мы быстро и надёжно выполняем как аппаратный ремонт компьютеров, ноутбуков, планшетов, мониторов и принтеров, так и установку операционных систем и программ.'],
    'about.statement':['ALOMaster.com <1>rəsmi və peşəkar</1> servis mərkəzlərini <2>vahid rəqəmsal məkanda</2> birləşdirən müasir onlayn texniki xidmət platformasıdır.',
                       'ALOMaster.com is a modern online technical service platform that unites <1>official and professional</1> service centers <2>in one digital space</2>.',
                       'ALOMaster.com — современная онлайн-платформа технического сервиса, объединяющая <1>официальные и профессиональные</1> сервисные центры <2>в едином цифровом пространстве</2>.'],
    'about.text2':    ['Kompüter, noutbuk, planşet, monitor və printerlərin həm aparat təmirini, həm də əməliyyat sistemləri və proqramların quraşdırılmasını sürətli və etibarlı şəkildə həyata keçiririk.',
                       'We quickly and reliably handle both hardware repair and the installation of operating systems and software for computers, laptops, tablets, monitors and printers.',
                       'Мы быстро и надёжно выполняем как аппаратный ремонт компьютеров, ноутбуков, планшетов, мониторов и принтеров, так и установку операционных систем и программ.'],
    'about.trackTitle':  ['Təmir Prosesini Onlayn İzləyin — Tam Nəzarət Sizdədir', 'Track Your Repair Online — You’re in Full Control', 'Отслеживайте ремонт онлайн — полный контроль у вас'],
    'about.trackTitle3': ['Təmir Prosesini Onlayn İzləyin', 'Track Your Repair Online', 'Отслеживайте ремонт онлайн'],
    'about.control':     ['Tam nəzarət sizdədir', 'You’re in full control', 'Полный контроль у вас'],
    'about.trackText':   ['Cihazınızı servisə təhvil verdikdən sonra “Görəsən düzəldimi?” sualı ilə gözləməyə ehtiyac qalmır. Sizə təqdim olunan fərdi izləmə kodu vasitəsilə sayt üzərindən cihazınızın statusunu (diaqnostika, təmir mərhələsi və ya təhvilə hazır olması) istənilən an real vaxt rejimində onlayn izləyə bilərsiniz.',
                          'Once you hand over your device, there’s no need to wait and wonder “Is it fixed yet?”. With the personal tracking code you receive, you can check your device’s status on the website at any time, in real time (diagnostics, repair stage or ready for pickup).',
                          'После сдачи устройства в сервис больше не нужно ждать с мыслью «Интересно, уже починили?». С помощью персонального кода отслеживания вы в любой момент можете проверить на сайте статус устройства в реальном времени (диагностика, этап ремонта или готовность к выдаче).'],
    'about.trackText2':  ['“Görəsən düzəldimi?” sualı ilə gözləməyə ehtiyac qalmır. Fərdi izləmə kodu ilə cihazınızın statusunu istənilən an real vaxt rejimində onlayn izləyə bilərsiniz.',
                          'No need to wait and wonder “Is it fixed yet?”. With your personal tracking code, you can follow your device’s status online in real time, at any moment.',
                          'Не нужно ждать с мыслью «Интересно, уже починили?». По персональному коду отслеживания вы в любой момент можете следить за статусом устройства онлайн в реальном времени.'],
    'about.trackText3':  ['Cihazınızı servisə təhvil verdikdən sonra “Görəsən düzəldimi?” sualı ilə gözləməyə ehtiyac qalmır. Fərdi izləmə kodu vasitəsilə cihazınızın statusunu (diaqnostika, təmir mərhələsi və ya təhvilə hazır olması) istənilən an real vaxt rejimində onlayn izləyə bilərsiniz.',
                          'Once you hand over your device, there’s no need to wait and wonder “Is it fixed yet?”. With your personal tracking code, you can follow your device’s status online in real time (diagnostics, repair stage or ready for pickup).',
                          'После сдачи устройства в сервис не нужно ждать с мыслью «Интересно, уже починили?». По персональному коду отслеживания вы в любой момент можете следить за статусом устройства онлайн (диагностика, этап ремонта или готовность к выдаче).'],
    'about.convTitle':   ['Servisə Gəlmədən Rahat Xidmət', 'Hassle-Free Service Without the Trip', 'Удобный сервис без поездки в мастерскую'],
    'about.f1':          ['Ünvandan təhvil və çatdırılma', 'Pickup and delivery', 'Забор с адреса и доставка'],
    'about.f1text':      ['Servisə gəlməyə vaxtınız yoxdursa, nümayəndəmiz ünvanınıza gələrək cihazı rəsmi təhvil-təslim aktı və izləmə kodu ilə qəbul edir, təmir bitdikdən sonra geri çatdırır.',
                          'No time to visit the service center? Our representative comes to your address, receives the device with an official handover certificate and a tracking code, and brings it back once the repair is done.',
                          'Нет времени ехать в сервис? Наш представитель приедет по вашему адресу, примет устройство по официальному акту приёма-передачи с кодом отслеживания и вернёт его после ремонта.'],
    'about.f2':          ['Şəffaf razılaşma', 'Transparent agreement', 'Прозрачные договорённости'],
    'about.f2text':      ['Əvvəlcə dəqiq diaqnostika aparılır, problemin səbəbi və qiyməti sizinlə razılaşdırılır — təmirə yalnız sizin təsdiqinizdən sonra başlanılır.',
                          'First we run an accurate diagnosis and agree on the cause and the price with you — the repair starts only after your approval.',
                          'Сначала проводится точная диагностика, причина и стоимость согласовываются с вами — ремонт начинается только после вашего подтверждения.'],
    'about.f3':          ['Peşəkar şəbəkə', 'Professional network', 'Профессиональная сеть'],
    'about.f3text':      ['Yalnız yoxlanılmış və zəmanətli xidmət göstərən rəsmi servis mərkəzləri ilə işləyirik.',
                          'We work only with verified official service centers that provide a warranty.',
                          'Мы работаем только с проверенными официальными сервисными центрами, которые дают гарантию.'],
    'about.f3short':     ['Yalnız yoxlanılmış və zəmanətli rəsmi servis mərkəzləri', 'Only verified official service centers with a warranty', 'Только проверенные официальные сервисные центры с гарантией'],
    'about.slogan':      ['Texniki problemlərin şəffaf və sürətli onlayn həlli!', 'Transparent and fast online solutions to tech problems!', 'Прозрачное и быстрое онлайн-решение технических проблем!'],
    'about.slogan2':     ['Texniki problemlərin şəffaf və sürətli onlayn həlli', 'Transparent and fast online solutions to tech problems', 'Прозрачное и быстрое онлайн-решение технических проблем'],
    'about.imgCap':      ['Aparat təmiri və proqram təminatı bir yerdə', 'Hardware repair and software in one place', 'Аппаратный ремонт и ПО в одном месте'],
    'dev.pc':            ['Kompüter', 'Computer', 'Компьютер'],
    'dev.laptop':        ['Noutbuk', 'Laptop', 'Ноутбук'],
    'dev.tablet':        ['Planşet', 'Tablet', 'Планшет'],
    'dev.monitor':       ['Monitor', 'Monitor', 'Монитор'],
    'dev.printer':       ['Printer', 'Printer', 'Принтер'],

    // services
    'svc.title':      ['Laptop və PC servis xidmətlərimiz', 'Our laptop & PC services', 'Наши услуги по ремонту ноутбуков и ПК'],
    'svc.title2':     ['Laptop və PC servis<br>xidmətlərimiz', 'Our laptop<br>& PC services', 'Ремонт ноутбуков<br>и компьютеров'],
    'svc.title3':     ['Nə ilə kömək<br>edə bilərik?', 'How can<br>we help?', 'Чем мы можем<br>помочь?'],
    'svc.text2':      ['Diaqnostikadan fərdi kompüter yığımına qədər — hər xidmətin ətraflı təsviri xidmətlər səhifəsindədir.',
                       'From diagnostics to custom PC builds — detailed descriptions of every service are on the services page.',
                       'От диагностики до сборки ПК на заказ — подробное описание каждой услуги на странице услуг.'],
    'svc.all':        ['Bütün xidmətlər', 'All services', 'Все услуги'],
    'svc.all2':       ['Bütün xidmətlərə bax', 'View all services', 'Смотреть все услуги'],
    'svc.all3':       ['Hamısına bax', 'View all', 'Смотреть все'],
    'svc.1':          ['Kompüter və Noutbuk Diaqnostikası', 'Computer & Laptop Diagnostics', 'Диагностика компьютеров и ноутбуков'],
    'svc.2':          ['Format və Proqramların Yenidən Qurulması', 'OS Reinstall & Software Setup', 'Переустановка системы и программ'],
    'svc.3':          ['Ehtiyat Hissələrinin Təmiri və Dəyişdirilməsi', 'Parts Repair & Replacement', 'Ремонт и замена комплектующих'],
    'svc.4':          ['Daxili Təmizlik və Termal Pasta Dəyişimi', 'Internal Cleaning & Thermal Paste Replacement', 'Чистка и замена термопасты'],
    'svc.5':          ['Batareya və Enerji Problemlərinin Həlli', 'Battery & Power Issues', 'Решение проблем с батареей и питанием'],
    'svc.6':          ['Virus Təmizlənməsi və Təhlükəsizlik', 'Virus Removal & Security', 'Удаление вирусов и защита'],
    'svc.7':          ['SSD Dəyişimi və Kompüterin Sürətləndirilməsi', 'SSD Upgrade & Computer Speed-Up', 'Замена SSD и ускорение компьютера'],
    'svc.8':          ['Məlumatların Bərpası (Data Recovery)', 'Data Recovery', 'Восстановление данных (Data Recovery)'],
    'svc.9':          ['İnternet və Şəbəkə Problemlərinin Həlli', 'Internet & Network Troubleshooting', 'Решение проблем с интернетом и сетью'],
    'svc.10':         ['Sifarişlə Fərdi Kompüter Yığımı (PC Build)', 'Custom PC Build', 'Сборка компьютера на заказ (PC Build)'],
    'svc.11':         ['Müştəri Rahatlığı Üçün Əlavə İmkanlar', 'Extra Services for Your Convenience', 'Дополнительные услуги для вашего удобства'],
    'svc.ctaTitle':   ['Qiymət sorğusu göndərin', 'Send a price request', 'Отправьте запрос цены'],
    'svc.ctaText':    ['Problemi yazın — qiyməti sizinlə razılaşdıraq.', 'Describe the problem — we’ll agree on the price with you.', 'Опишите проблему — согласуем с вами стоимость.'],
    // short service names (ticker, footer)
    'svs.diag':       ['Diaqnostika', 'Diagnostics', 'Диагностика'],
    'svs.format':     ['Format və proqramlar', 'OS & software', 'Система и программы'],
    'svs.hw':         ['Hardware təmiri', 'Hardware repair', 'Аппаратный ремонт'],
    'svs.paste':      ['Termal pasta', 'Thermal paste', 'Термопаста'],
    'svs.battery':    ['Batareya və enerji', 'Battery & power', 'Батарея и питание'],
    'svs.virus':      ['Virus təmizlənməsi', 'Virus removal', 'Удаление вирусов'],
    'svs.ssd':        ['SSD ilə 5–10x sürət', '5–10x faster with SSD', 'В 5–10 раз быстрее с SSD'],
    'svs.ssd2':       ['SSD və sürətləndirmə', 'SSD & speed-up', 'SSD и ускорение'],
    'svs.data':       ['Data Recovery', 'Data recovery', 'Восстановление данных'],
    'svs.wifi':       ['Wi-Fi və şəbəkə', 'Wi-Fi & network', 'Wi-Fi и сеть'],
    'svs.build':      ['PC Build', 'PC build', 'Сборка ПК'],
    'svs.remote':     ['Remote yardım', 'Remote help', 'Удалённая помощь'],

    // partners
    'prt.title1':     ['Bizə etibar edən şirkətlər', 'Companies that trust us', 'Компании, которые нам доверяют'],
    'prt.title2':     ['Əməkdaşlıq etdiyimiz şirkətlər', 'Companies we work with', 'Компании, с которыми мы сотрудничаем'],
    'prt.title3':     ['Bizimlə işləyənlər', 'Who works with us', 'С нами работают'],
    'prt.all':        ['Bütün əməkdaşlar', 'All partners', 'Все партнёры'],

    // CTA + price request
    'cta.title':      ['Cihazınızla bağlı problem var?', 'Having trouble with your device?', 'Проблема с устройством?'],
    'cta.text':       ['Problemi qısaca yazın — diaqnostikadan sonra qiyməti sizinlə razılaşdırırıq. Təmirə yalnız sizin təsdiqinizdən sonra başlanılır.',
                       'Briefly describe the problem — after diagnostics we agree on the price with you. The repair starts only after your approval.',
                       'Кратко опишите проблему — после диагностики мы согласуем с вами стоимость. Ремонт начинается только после вашего подтверждения.'],
    'cta.send':       ['Qiymət sorğusu göndər', 'Send price request', 'Отправить запрос цены'],
    'cta.callHours':  ['Zəng edin · 11:00 – 22:00', 'Call us · 11:00 – 22:00', 'Звоните · 11:00 – 22:00'],
    'price.title2':   ['Problemi yazın —<br><1>qiyməti razılaşdıraq</1>', 'Describe the problem —<br><1>let’s agree on the price</1>', 'Опишите проблему —<br><1>согласуем цену</1>'],
    'price.title3':   ['Problemi yazın, qiyməti birlikdə razılaşdıraq', 'Describe the problem and we’ll agree on the price together', 'Опишите проблему — согласуем цену вместе'],
    'price.text':     ['Diaqnostikadan sonra problemin səbəbi və qiyməti sizinlə razılaşdırılır. Təmirə yalnız sizin təsdiqinizdən sonra başlanılır.',
                       'After diagnostics, we agree on the cause of the problem and the price with you. The repair starts only after your approval.',
                       'После диагностики причина неисправности и стоимость согласовываются с вами. Ремонт начинается только после вашего подтверждения.'],
    'price.direct':   ['Birbaşa yazın', 'Message us directly', 'Напишите напрямую'],
    'price.phone':    ['Telefon', 'Phone', 'Телефон'],
    'price.email':    ['Email', 'Email', 'Эл. почта'],
    'price.hours':    ['İş saatları', 'Working hours', 'Часы работы'],
    'form.title1':    ['Məlumatları doldurun — sizinlə tezliklə əlaqə saxlayacağıq.', 'Fill in the details — we’ll get back to you shortly.', 'Заполните форму — мы скоро с вами свяжемся.'],
    'form.title2':    ['Qiymət sorğusu forması', 'Price request form', 'Форма запроса цены'],
    'form.sub2':      ['Bütün xanaları doldurun, sizinlə əlaqə saxlayaq.', 'Fill in all fields and we’ll contact you.', 'Заполните все поля — мы с вами свяжемся.'],
    'form.title3':    ['Sorğu forması', 'Request form', 'Форма запроса'],
    'form.device':    ['Texnikanın adı', 'Device', 'Устройство'],
    'form.problem':   ['Problemi', 'Problem', 'Проблема'],
    'form.name':      ['Adınız', 'Your name', 'Ваше имя'],
    'form.fullname':  ['Ad, soyad', 'Full name', 'Имя и фамилия'],
    'form.phone':     ['Əlaqə nömrəsi', 'Phone number', 'Контактный номер'],
    'form.extra':     ['Əlavə məlumat', 'Additional details', 'Дополнительно'],
    'form.message':   ['Mətn', 'Message', 'Сообщение'],
    'form.ph.dev1':   ['Məs: Lenovo IdeaPad 5', 'E.g. Lenovo IdeaPad 5', 'Напр.: Lenovo IdeaPad 5'],
    'form.ph.dev2':   ['Məs: ASUS VivoBook 15', 'E.g. ASUS VivoBook 15', 'Напр.: ASUS VivoBook 15'],
    'form.ph.dev3':   ['Məs: MacBook Air M1', 'E.g. MacBook Air M1', 'Напр.: MacBook Air M1'],
    'form.ph.pr1':    ['Məs: ekran sınıb', 'E.g. broken screen', 'Напр.: разбит экран'],
    'form.ph.pr2':    ['Məs: şarj almır', 'E.g. won’t charge', 'Напр.: не заряжается'],
    'form.ph.pr3':    ['Məs: klaviatura işləmir', 'E.g. keyboard not working', 'Напр.: не работает клавиатура'],
    'form.ph.msg1':   ['Problemi ətraflı yazın...', 'Describe the problem in detail...', 'Опишите проблему подробнее...'],
    'form.ph.msg2':   ['Problemi ətraflı təsvir edin...', 'Describe the problem in detail...', 'Подробно опишите проблему...'],
    'form.ph.msg3':   ['Əlavə qeydləriniz...', 'Any additional notes...', 'Дополнительные заметки...'],
    'form.send':      ['Göndər', 'Send', 'Отправить'],
    'form.send2':     ['Sorğunu göndər', 'Send request', 'Отправить запрос'],
    'form.privacy':   ['Məlumatlarınız yalnız sorğunuzun cavablandırılması üçün istifadə olunur.', 'Your data is used only to respond to your request.', 'Ваши данные используются только для ответа на запрос.'],
    'form.close':     ['Bağla', 'Close', 'Закрыть'],
    'form.demo':      ['Prototip: forma PHP versiyasında işləyəcək.', 'Prototype: the form will work in the PHP version.', 'Прототип: форма заработает в PHP-версии.'],

    // footer
    'ft.desc':        ['Rəsmi və peşəkar servis mərkəzlərini vahid rəqəmsal məkanda birləşdirən onlayn texniki xidmət platforması.',
                       'An online technical service platform that unites official and professional service centers in one digital space.',
                       'Онлайн-платформа технического сервиса, объединяющая официальные и профессиональные сервисные центры в едином цифровом пространстве.'],
    'ft.popular':     ['Populyar xidmətlər', 'Popular services', 'Популярные услуги'],
    'ft.copy':        ['© 2026 ALOMaster.com. Bütün hüquqlar qorunur.', '© 2026 ALOMaster.com. All rights reserved.', '© 2026 ALOMaster.com. Все права защищены.'],
    'ft.repair':      ['Kompüter, noutbuk, planşet, monitor və printer təmiri', 'Computer, laptop, tablet, monitor and printer repair', 'Ремонт компьютеров, ноутбуков, планшетов, мониторов и принтеров'],
    'ft.devices':     ['Kompüter · Noutbuk · Planşet · Monitor · Printer', 'Computers · Laptops · Tablets · Monitors · Printers', 'Компьютеры · Ноутбуки · Планшеты · Мониторы · Принтеры'],

    // image alt texts
    'alt.laptop':     ['Noutbuk təmiri', 'Laptop repair', 'Ремонт ноутбука'],
    'alt.support':    ['Onlayn dəstək', 'Online support', 'Онлайн-поддержка'],
    'alt.board':      ['Ana plata təmiri', 'Motherboard repair', 'Ремонт материнской платы'],
    'alt.board2':     ['Noutbukun ana platası', 'Laptop motherboard', 'Материнская плата ноутбука'],
    'alt.hdd':        ['Sərt diskin təmiri', 'Hard drive repair', 'Ремонт жёсткого диска'],
    'alt.hdd2':       ['Sərt disk təmiri', 'Hard drive repair', 'Ремонт жёсткого диска'],
    'alt.paste':      ['Termal pasta dəyişimi', 'Thermal paste replacement', 'Замена термопасты'],
  };

  const LANGS = ['az', 'en', 'ru'];
  const STORE = 'alomaster-lang';
  const ATTRS = ['placeholder', 'aria-label', 'alt', 'title'];
  const INLINE = new Set(['SPAN', 'MARK', 'B', 'STRONG', 'EM']);
  const norm = s => s.replace(/\s+/g, ' ').trim();

  const byAz = new Map();
  for (const [k, v] of Object.entries(D)) { const a = norm(v[0]); if (!byAz.has(a)) byAz.set(a, k); }

  // Element with inline highlights (<span>, <mark>, <br>) -> "text <1>part</1> text"
  const signature = el => {
    let sig = '', inline = false; const tags = [];
    for (const n of el.childNodes) {
      if (n.nodeType === 3) sig += n.data;
      else if (n.nodeType === 1) {
        if (n.tagName === 'BR') { sig += '<br>'; inline = true; }
        else if (INLINE.has(n.tagName) && !n.children.length && n.textContent.trim()) {
          tags.push(n.cloneNode(false)); sig += `<${tags.length}>${n.textContent}</${tags.length}>`; inline = true;
        } else return null;
      }
    }
    return inline ? { sig: norm(sig), tags } : null;
  };

  const records = [];
  const scan = el => {
    for (const a of ATTRS.concat(el.tagName === 'META' ? ['content'] : [])) {
      const v = el.getAttribute && el.getAttribute(a);
      const k = v && byAz.get(norm(v));
      if (k) records.push({ t: 'attr', el, a, k });
    }
    const s = signature(el);
    if (s) { const k = byAz.get(s.sig); if (k) { records.push({ t: 'html', el, k, tags: s.tags }); return; } }
    for (const n of [...el.childNodes]) {
      if (n.nodeType === 3) {
        const k = byAz.get(norm(n.data));
        if (k) { const m = n.data.match(/^(\s*)[\s\S]*?(\s*)$/); records.push({ t: 'text', node: n, k, pre: m[1], post: m[2] }); }
      } else if (n.nodeType === 1 && n.tagName !== 'SCRIPT' && n.tagName !== 'STYLE') scan(n);
    }
  };

  // Rebuild an element from "text <1>part</1><br>text" without innerHTML
  const build = (el, str, tags) => {
    el.textContent = '';
    const re = /<(\d+)>([\s\S]*?)<\/\1>|<br>/g; let last = 0, m;
    while ((m = re.exec(str))) {
      if (m.index > last) el.append(str.slice(last, m.index));
      if (m[0] === '<br>') el.append(document.createElement('br'));
      else { const t = (tags[m[1] - 1] || document.createElement('span')).cloneNode(false); t.textContent = m[2]; el.append(t); }
      last = re.lastIndex;
    }
    if (last < str.length) el.append(str.slice(last));
  };

  let cur = 'az';
  const apply = lang => {
    const i = LANGS.indexOf(lang); if (i < 0) return;
    cur = lang;
    for (const r of records) {
      const v = D[r.k][i] || D[r.k][0];
      if (r.t === 'text') r.node.data = r.pre + v + r.post;
      else if (r.t === 'attr') r.el.setAttribute(r.a, v);
      else build(r.el, v, r.tags);
    }
    document.documentElement.lang = lang;
    document.querySelectorAll('[data-lang]').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.lang === lang)));
    try { localStorage.setItem(STORE, lang); } catch (e) {}
    const url = new URL(location.href);
    if (lang === 'az') url.searchParams.delete('lang'); else url.searchParams.set('lang', lang);
    history.replaceState(null, '', url);
    document.dispatchEvent(new CustomEvent('langchange', { detail: lang }));
  };

  scan(document.documentElement);
  document.querySelectorAll('[data-lang]').forEach(b => b.addEventListener('click', () => apply(b.dataset.lang)));

  let start = new URLSearchParams(location.search).get('lang');
  if (!LANGS.includes(start)) { try { start = localStorage.getItem(STORE); } catch (e) { start = null; } }
  apply(LANGS.includes(start) ? start : 'az');

  window.i18n = {
    get lang() { return cur; },
    set: apply,
    t: az => { const k = byAz.get(norm(az)); return k ? (D[k][LANGS.indexOf(cur)] || D[k][0]) : az; },
    dict: D,
  };
})();
