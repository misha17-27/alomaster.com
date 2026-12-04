<?php
/*
 * ALOMaster.com — konfiqurasiya nümunəsi.
 * Bu faylı config.php adı ilə kopyalayın və məlumatları doldurun.
 * config.php git-ə əlavə olunmur (.gitignore).
 */
return [
    'db' => [
        // Hostinqdə: 'mysql'. Lokal test üçün: 'sqlite' (heç nə quraşdırmaq lazım deyil).
        'driver' => 'mysql',
        'path'   => dirname(__DIR__) . '/storage/database.sqlite', // yalnız sqlite üçün
        'host'   => 'localhost',
        'port'   => 3306,
        'name'   => 'alomaster',
        'user'   => 'root',
        'pass'   => '',
    ],

    // Boş = avtomatik təyin olunur. Yalnız lazım olsa əl ilə yazın, məs: '/yeni' (sayt alt qovluqdadırsa)
    'base_url' => '',

    // Saytın tam ünvanı (canonical, hreflang, sitemap linkləri üçün). Boşdursa, sorğudakı domen götürülür.
    'site_url' => 'https://alomaster.com',

    // Xətaları ekranda göstər (yalnız lokal test üçün true)
    'debug' => false,

    'timezone' => 'Asia/Baku',

    // Admin girişində Cloudflare Turnstile (istəyə görə). Açarlar boşdursa söndürülüb.
    'turnstile' => [
        'site_key' => '',
        'secret'   => '',
    ],
];
