# ALOMaster.com — сайт на PHP + админ-панель

Новая версия сайта [alomaster.com](https://alomaster.com) (раньше был на WordPress).
Три языка: **az / en / ru**. Чистый PHP 8.1+, без фреймворков и Composer. MySQL/MariaDB на хостинге, SQLite для локальной проверки.

## Структура проекта

```
public/              ← единственная папка, открытая из браузера (document root)
  index.php            единая точка входа: все страницы, sitemap.xml, api/…, install
  .htaccess            всё, что не файл, → index.php
  admin/index.php      вход в админку (код — в app/admin/)
  admin/assets/        admin.css, admin.js
  assets/css, js/      оформление и скрипты сайта
  uploads/             картинки, загруженные в админке (не в git, PHP тут не выполняется)
  robots.txt

app/                 ← PHP-код (закрыт для браузера)
  bootstrap.php        константы путей, настройки, подключение ядра
  core/                db, helpers, i18n (языки), auth, icons
  site/router.php      адреса страниц, языки, 301-редиректы со старых адресов
  site/helpers.php     ссылки, данные для шаблонов, render_page() / block()
  admin/               админ-панель: index.php, lib.php, crud.php, sections/, lang/az.php
  api/                 track.php, price-request.php
  install.php          установщик

views/               ← HTML-шаблоны
  layout.php           <head>, шапка, подвал, окно запроса цены
  pages/               home, about, services, tracking, partners, price, contact, 404
  blocks/              общие блоки: page-hero, track-box, track-form, about, services-grid, partners-marquee, cta, how, price-form…
  sitemap.php          sitemap.xml

config/              config.sample.php → config.php (не в git)
database/            schema.php (таблицы), seed.php + seed/*.json (начальные тексты, услуги, слайды)
storage/             SQLite-база, installed.lock (не в git)
docs/                ТЗ (ALOMaster.docx) и HTML-прототипы трёх дизайнов (выбрана версия 1)
.htaccess            запасной вариант, если домен смотрит не в public/, а в корень проекта
.cpanel.yml          выкладка из cPanel → Git Version Control в public_html
```

## Адреса страниц

| Страница | az | en / ru | Шаблон |
|---|---|---|---|
| Главная: слайдер, поиск по коду, о нас, услуги, партнёры | `/` | `/en/`, `/ru/` | `views/pages/home.php` |
| О нас | `/haqqimizda` | `/en/haqqimizda` | `about.php` |
| Услуги (все с описанием, меню слева / чипсы на телефоне) | `/xidmetler` | `/en/xidmetler` | `services.php` |
| Отслеживание заказа | `/izleme?kod=ALM-123456` | `/en/izleme?kod=…` | `tracking.php` |
| Партнёры | `/emekdaslar` | `/en/emekdaslar` | `partners.php` |
| Запрос цены | `/qiymet-sorgusu` | `/en/qiymet-sorgusu` | `price.php` |
| Контакты (+ карта, если задана в настройках) | `/elaqe` | `/en/elaqe` | `contact.php` |
| Несуществующий адрес | — | — | `404.php` |

- Язык определяется адресом. Для поисковиков есть `hreflang`, `canonical` и `/sitemap.xml` со всеми тремя языками.
- Старые адреса (`xidmetler.php`, `?lang=en`, `index.php`, `/az/…`) отправляются на новые с кодом 301.
- Список страниц и меню: `SITE_ROUTES` и `SITE_NAV` в `app/site/helpers.php`. Новая страница = строка в `SITE_ROUTES` + файл в `views/pages/`.
- Форма запроса цены открывается окном на любой странице и отправляется без перезагрузки. Без JavaScript она тоже работает (обычная отправка формы).
- Адаптивность: от 320 px (телефон) до широких экранов. Меню сворачивается в «бургер» на экранах уже 1200 px.

## Админ-панель (`/admin/`)

- **Вход**: e-mail + пароль, защита от перебора (5 попыток за 15 минут), по желанию Cloudflare Turnstile.
- **Панель**: заказы в работе, выдано за месяц, новые запросы, клиенты, последние заказы и запросы.
- **Заказы (трекинг)**: для каждого клиента создаётся код отслеживания (`ALM-123456`). Поля из ТЗ: марка и модель техники, дата приёма, проблема, выполненные работы, заменённые детали, общая стоимость, дата выдачи, имя и телефон клиента, статус (*qəbul edilib / təmirdədir / gözləmədə + səbəb / geri qaytarılıb / təhvil verilib*). Дополнительно:
  - история статусов;
  - печать акта приёма;
  - отправка клиенту кода и ссылки в WhatsApp;
  - внутренняя заметка, которую клиент не видит.
- **Клиенты**: база формируется сама. Все ремонты одного клиента собираются в одной карточке по номеру телефона. Есть поиск, сумма по клиенту и объединение дублей.
- **Запросы цены**: заявки из формы *Qiymət sorğusu* (техника, проблема, имя, телефон, текст). Статусы, заметки, ответ в WhatsApp, создание заказа из заявки в один клик.
- **Слайдер, Услуги, Партнёры**: всё на трёх языках, загрузка картинок, порядок меняется перетаскиванием, элементы можно скрывать. Ссылки кнопок слайдера: имя страницы (`qiymet-sorgusu`, `xidmetler#ssd`), `whatsapp` или полный адрес.
- **Тексты сайта**: все надписи сайта по блокам, на трёх языках, с поиском и кнопкой «вернуть исходный текст».
- **Настройки**:
  - телефоны, e-mail, часы работы, адрес, карта;
  - две фотографии блока «О нас»;
  - номер WhatsApp и текст первого сообщения;
  - соцсети, логотип, favicon, картинка для соцсетей;
  - префикс кода, e-mail для уведомлений о заявках;
  - код счётчиков.
- **Администраторы и профиль**: добавление админов, смена пароля.
- Интерфейс админки на **русском и азербайджанском** (переключатель RU / AZ вверху).

## API для сайта

- `GET /api/track?kod=ALM-123456&lang=az` — данные заказа в JSON. Имя и телефон клиента маскируются, внутренние заметки не отдаются. Ограничение: 30 запросов за 10 минут с одного IP.
- `POST /api/price-request` — поля `device, problem, name, phone, message, lang`, плюс скрытое поле-ловушка `website` против ботов.
  - AJAX-запрос получает ответ в JSON.
  - Обычная форма возвращает посетителя на ту же страницу с `?sorgu=ok`.
  - Ограничение: 5 заявок за 10 минут с одного IP.

## Установка на хостинг (cPanel, основной домен)

Требования: PHP 8.1+, расширения `pdo_mysql`, `mbstring`, `fileinfo`; MySQL/MariaDB. Сайт работает через Cloudflare: настоящий IP посетителя берётся из `CF-Connecting-IP`, но только для запросов, которые реально пришли с серверов Cloudflare.

1. **PHP.** cPanel → *MultiPHP Manager*: для alomaster.com выбрать PHP 8.1 или новее.
2. **Код.** cPanel → *Git™ Version Control* → *Create*: Clone URL `https://github.com/misha17-27/alomaster.com.git`, Repository Path `repositories/alomaster.com` (не `public_html`: cPanel клонирует только в пустую папку).
3. **Выкладка.** *Manage* → *Pull or Deploy* → *Deploy HEAD Commit*. `.cpanel.yml` копирует сайт в `/home/alomaster/public_html`:
   - `config/config.php`, `storage/` и `public/uploads/` на сервере не трогаются (их нет в git);
   - остальные файлы в `public_html` остаются; корневой `.htaccess` отправляет всё в `public/`;
   - строка версии PHP, которую cPanel пишет в `.htaccess`, сохраняется;
   - прежний `.htaccess` при первой выкладке сохраняется как `.htaccess.before-alomaster` (откат — переименовать обратно).
4. **База.** cPanel → *MySQL® Databases*: создать базу и пользователя, дать ему *ALL PRIVILEGES* на базу.
5. **Настройки** (один раз): *File Manager* → `public_html/config/` → скопировать `config.sample.php` в `config.php` и вписать имя базы, пользователя и пароль (с префиксом аккаунта, например `alomaster_site`). `site_url` уже `https://alomaster.com`, `debug` — `false`.
6. **Установка.** Открыть `https://alomaster.com/install`: создадутся таблицы, тексты, услуги, слайды, партнёры и первый администратор. Установщик после этого блокируется (`storage/installed.lock`).
7. **Обновления:** изменения на GitHub → *Update from Remote* → *Deploy HEAD Commit*.

При обновлении кода новые тексты и настройки сами добавляются в базу, когда администратор открывает админку. Существующие тексты не меняются.

Если когда-нибудь document root домена можно будет направить прямо в `public/`, корневой `.htaccess` не понадобится.

**nginx** (вместо `.htaccess`): `root …/public;`, `location / { try_files $uri $uri/ /index.php?$query_string; }`, обработка `*.php` через PHP-FPM, и запрет выполнения PHP в `/uploads/`.

## Локальная проверка (без MySQL)

```powershell
copy config\config.sample.php config\config.php   # в config.php: 'driver' => 'sqlite', 'debug' => true
php app/install.php admin@example.test "ПарольМин8Символов" "Admin"
php -S 127.0.0.1:8090 -t public public/index.php
```

Сайт: http://127.0.0.1:8090/ · Админка: http://127.0.0.1:8090/admin/

## Важно

- Картинки старого сайта (логотип, favicon, слайдер, партнёры, фото «О нас») перенесены из бэкапа WordPress в `public/assets/img/`. Если в базе остались ссылки на `alomaster.com/wp-content/uploads/…`, при первом открытии сайта после обновления они сами заменяются на новые пути (`migrate_old_images()` в `database/seed.php`). Старые адреса картинок `/wp-content/uploads/…` отправляются на новые с кодом 301.
- Старые HTML-прототипы в `public_html` (`index.html`, `versiya-*.html`, `i18n.js`) после выкладки не открываются, их можно удалить.
- Старые адреса страниц WordPress не перенаправляются на новые. Если у старого сайта были проиндексированные страницы, для них стоит добавить 301-редиректы (в `app/site/router.php` или `.htaccess`).
