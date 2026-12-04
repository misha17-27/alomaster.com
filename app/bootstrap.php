<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));

$cfgFile = ROOT . '/config.php';
if (!is_file($cfgFile)) {
    http_response_code(500);
    exit('config.php tapılmadı. config.sample.php faylını config.php adı ilə kopyalayıb doldurun.');
}
$GLOBALS['CONFIG'] = require $cfgFile;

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

require __DIR__ . '/db.php';
require __DIR__ . '/schema.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/i18n.php';
require __DIR__ . '/auth.php';
