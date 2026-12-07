<?php
/*
 * Loads the configuration and the core functions. Every entry point starts here:
 * public/index.php (site, API, installer) and public/admin/index.php (admin panel).
 */
declare(strict_types=1);

define('ROOT', dirname(__DIR__));          // project folder
define('APP_DIR', __DIR__);                // PHP code
define('PUBLIC_DIR', ROOT . '/public');    // the only folder visitors can open
define('VIEWS_DIR', ROOT . '/views');      // page templates

$cfgFile = ROOT . '/config/config.php';
if (!is_file($cfgFile)) {
    http_response_code(500);
    exit('config/config.php tapılmadı. config/config.sample.php faylını config.php adı ilə kopyalayıb doldurun.');
}
$GLOBALS['CONFIG'] = require $cfgFile;

if (PHP_SAPI !== 'cli') header_remove('X-Powered-By'); // do not tell visitors the PHP version

function config(string $key, $default = null)
{
    $v = $GLOBALS['CONFIG'];
    foreach (explode('.', $key) as $k) {
        if (!is_array($v) || !array_key_exists($k, $v)) return $default;
        $v = $v[$k];
    }
    return $v;
}

date_default_timezone_set((string) config('timezone', 'Asia/Baku'));
error_reporting(E_ALL);
ini_set('display_errors', config('debug') ? '1' : '0');
mb_internal_encoding('UTF-8');

require APP_DIR . '/core/db.php';
require ROOT . '/database/schema.php';
require APP_DIR . '/core/icons.php';
require APP_DIR . '/core/helpers.php';
require APP_DIR . '/core/i18n.php';
require APP_DIR . '/core/auth.php';
require APP_DIR . '/core/mail.php';
