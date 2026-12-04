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
        'path'   => __DIR__ . '/storage/database.sqlite', // yalnız sqlite üçün
        'host'   => 'localhost',
        'port'   => 3306,
        'name'   => 'alomaster',
        'user'   => 'root',
        'pass'   => '',
    ],

    // Sayt domenin kökündədirsə boş saxlayın. Alt qovluqdadırsa, məs: '/yeni'
    'base_url' => '',

    // Xətaları ekranda göstər (yalnız lokal test üçün true)
    'debug' => false,

    'timezone' => 'Asia/Baku',

    // Admin girişində Cloudflare Turnstile (istəyə görə). Açarlar boşdursa söndürülüb.
    'turnstile' => [
        'site_key' => '',
        'secret'   => '',
    ],
];
