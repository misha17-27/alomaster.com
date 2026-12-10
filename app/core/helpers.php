<?php
/* General helpers: escaping, URLs, CSRF, flash messages, settings, uploads, phones, rate limiting. */

function e($s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function now(): string
{
    return date('Y-m-d H:i:s');
}

/*
 * Path of the site as the browser sees it: '' at the domain root, '/yeni' in a subfolder.
 * Found from the running script, so it works both when the domain points at public/
 * and when it points at the project folder (then .htaccess adds /public internally and links must not show it).
 * config 'base_url' overrides the detection.
 */
function base_url(): string
{
    static $base = null;
    if ($base !== null) return $base;
    $cfg = rtrim((string) config('base_url', ''), '/');
    if ($cfg !== '' || PHP_SAPI === 'cli') return $base = $cfg;

    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    $file = str_replace('\\', '/', (string) realpath((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')));
    $pub = str_replace('\\', '/', PUBLIC_DIR);
    // the script inside public/: /index.php or /admin/index.php
    $rel = $file !== '' && str_starts_with($file, $pub . '/') ? substr($file, strlen($pub)) : '/' . basename($script);
    if (str_ends_with($script, $rel)) {
        $dir = substr($script, 0, -strlen($rel));
    } else {
        // some servers put the requested address here (php -S with *.php addresses): use the document root instead
        $doc = str_replace('\\', '/', (string) realpath((string) ($_SERVER['DOCUMENT_ROOT'] ?? '')));
        $dir = $doc !== '' && str_starts_with($pub . '/', rtrim($doc, '/') . '/') ? substr($pub, strlen(rtrim($doc, '/'))) : '';
    }
    $uri = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
    if (str_ends_with($dir, '/public') && !str_starts_with($uri . '/', $dir . '/')) $dir = substr($dir, 0, -7);
    return $base = rtrim($dir, '/');
}

function url(string $path = ''): string
{
    return base_url() . '/' . ltrim($path, '/');
}

/* Image / file path stored in DB: either an absolute URL or a path relative to the site root. */
function media_url(?string $path): string
{
    $path = (string) $path;
    if ($path === '') return '';
    if (preg_match('~^(https?:)?//~i', $path)) return $path;
    // a file of public/ gets its change time: a new or replaced picture is never taken from an old cache
    // (Cloudflare and browsers keep pictures, even a "not found" answer, for up to a month)
    $file = PUBLIC_DIR . '/' . ltrim($path, '/');
    if (!preg_match('~[?#]|\.\.~', $path) && is_file($file)) {
        return url($path) . '?v=' . filemtime($file);
    }
    return url($path);
}

function redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function input(string $key, $default = '')
{
    $v = $_POST[$key] ?? $_GET[$key] ?? $default;
    return is_string($v) ? trim($v) : $v;
}

function post(string $key, string $default = ''): string
{
    $v = $_POST[$key] ?? $default;
    return is_string($v) ? trim($v) : $default;
}

function str_cut(?string $s, int $len): string
{
    $s = trim((string) $s);
    return mb_strlen($s) > $len ? mb_substr($s, 0, $len) : $s;
}

function excerpt(?string $s, int $len = 80): string
{
    $s = preg_replace('/\s+/u', ' ', trim(strip_tags((string) $s)));
    return mb_strlen($s) > $len ? mb_substr($s, 0, $len - 1) . '…' : $s;
}

/* Cloudflare edge networks (https://www.cloudflare.com/ips/). The site runs behind Cloudflare. */
const CLOUDFLARE_NETS = [
    '173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22', '141.101.64.0/18', '108.162.192.0/18',
    '190.93.240.0/20', '188.114.96.0/20', '197.234.240.0/22', '198.41.128.0/17', '162.158.0.0/15', '104.16.0.0/13',
    '104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22',
    '2400:cb00::/32', '2606:4700::/32', '2803:f800::/32', '2405:b500::/32', '2405:8100::/32', '2a06:98c0::/29', '2c0f:f248::/32',
];

function ip_in_net(string $ip, string $cidr): bool
{
    [$net, $bits] = explode('/', $cidr) + [1 => '128'];
    $a = @inet_pton($ip);
    $b = @inet_pton($net);
    if ($a === false || $b === false || strlen($a) !== strlen($b)) return false;
    $bytes = intdiv((int) $bits, 8);
    $rest = (int) $bits % 8;
    if (strncmp($a, $b, $bytes) !== 0) return false;
    if ($rest === 0) return true;
    $mask = chr((0xFF << (8 - $rest)) & 0xFF);
    return ($a[$bytes] & $mask) === ($b[$bytes] & $mask);
}

/*
 * Visitor's address (used for rate limits and the log of logins and requests).
 * Behind Cloudflare REMOTE_ADDR is Cloudflare's server; the visitor is in CF-Connecting-IP.
 * That header is trusted only when the request really comes from Cloudflare, so it cannot be faked.
 */
function client_ip(): string
{
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
    $cf = (string) ($_SERVER['HTTP_CF_CONNECTING_IP'] ?? '');
    if ($cf !== '' && filter_var($cf, FILTER_VALIDATE_IP)) {
        foreach (CLOUDFLARE_NETS as $net) {
            if (ip_in_net($ip, $net)) {
                $ip = $cf;
                break;
            }
        }
    }
    return substr($ip, 0, 64);
}

function json_out(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

/* ---------- sessions, CSRF, flash ---------- */

function start_session(string $name = 'alm_sess'): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_name($name);
    session_set_cookie_params(['lifetime' => 0, 'path' => (base_url() ?: '') . '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
    ini_set('session.use_strict_mode', '1');
    session_start();
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_ok(): bool
{
    $t = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return is_string($t) && !empty($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $t);
}

function flash(string $type, string $msg): void
{
    $_SESSION['_flash'][] = [$type, $msg];
}

function take_flashes(): array
{
    $f = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $f;
}

/* ---------- settings ---------- */

function settings_all(bool $fresh = false): array
{
    static $cache = null;
    if ($cache === null || $fresh) {
        $cache = [];
        try {
            foreach (rows('SELECT skey, value FROM settings') as $r) $cache[$r['skey']] = (string) $r['value'];
        } catch (PDOException $e) {
            $cache = [];
        }
    }
    return $cache;
}

function setting(string $key, string $default = ''): string
{
    $all = settings_all();
    return isset($all[$key]) && $all[$key] !== '' ? $all[$key] : $default;
}

function setting_set(string $key, ?string $value): void
{
    $value = (string) $value;
    if (val('SELECT COUNT(*) FROM settings WHERE skey = ?', [$key])) {
        q('UPDATE settings SET value = ? WHERE skey = ?', [$value, $key]);
    } else {
        q('INSERT INTO settings (skey, value) VALUES (?, ?)', [$key, $value]);
    }
}

/* ---------- phones & WhatsApp ---------- */

/* Digits only, Azerbaijani numbers brought to 994XXXXXXXXX. */
function normalize_phone(?string $phone): string
{
    $d = preg_replace('/\D+/', '', (string) $phone);
    if ($d === '') return '';
    if (str_starts_with($d, '00')) $d = substr($d, 2);
    if (strlen($d) === 10 && $d[0] === '0') $d = '994' . substr($d, 1);
    elseif (strlen($d) === 9) $d = '994' . $d;
    return $d;
}

function tel_href(?string $phone): string
{
    $d = normalize_phone($phone);
    return $d ? 'tel:+' . $d : '';
}

function wa_link(?string $phone = null, string $text = ''): string
{
    $d = normalize_phone($phone ?? setting('whatsapp', setting('phone')));
    if (!$d) return '';
    return 'https://wa.me/' . $d . ($text !== '' ? '?text=' . rawurlencode($text) : '');
}

function mask_name(?string $name): string
{
    $parts = preg_split('/\s+/u', trim((string) $name)) ?: [];
    $out = [];
    foreach ($parts as $i => $p) {
        if ($p === '') continue;
        $first = mb_substr($p, 0, 1);
        $out[] = $i === 0 ? $first . str_repeat('*', max(2, mb_strlen($p) - 1)) : $first . '.';
    }
    return implode(' ', $out);
}

function mask_phone(?string $phone): string
{
    $d = preg_replace('/\D+/', '', (string) $phone);
    if (strlen($d) < 4) return '';
    return str_repeat('•', 3) . ' ' . substr($d, -4, 2) . ' ' . substr($d, -2);
}

/* ---------- rate limiting (hits table) ---------- */

function rate_limited(string $action, int $max, int $minutes, bool $record = true): bool
{
    $since = date('Y-m-d H:i:s', time() - $minutes * 60);
    $ip = client_ip();
    $n = (int) val('SELECT COUNT(*) FROM hits WHERE ip = ? AND action = ? AND created_at >= ?', [$ip, $action, $since]);
    if ($n >= $max) return true;
    if ($record) {
        insert('hits', ['ip' => $ip, 'action' => $action, 'created_at' => now()]);
        if (random_int(1, 50) === 1) q('DELETE FROM hits WHERE created_at < ?', [date('Y-m-d H:i:s', time() - 86400)]);
    }
    return false;
}

/* ---------- uploads ---------- */

const UPLOAD_TYPES = [
    'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif',
    'image/x-icon' => 'ico', 'image/vnd.microsoft.icon' => 'ico',
];

/* Largest file the server takes, in MB: our cap or PHP's upload_max_filesize, whichever is smaller. */
function upload_limit_mb(int $cap = 8): string
{
    $ini = trim((string) ini_get('upload_max_filesize'));
    $n = (float) $ini;
    $n *= match (strtoupper(substr($ini, -1))) { 'G' => 1024, 'M' => 1, 'K' => 1 / 1024, default => 1 / 1048576 };
    $mb = $n > 0 ? min($cap, $n) : $cap;
    return rtrim(rtrim(number_format($mb, 1, '.', ''), '0'), '.');
}

/**
 * Saves an uploaded image to public/uploads/<folder>/ and returns its relative path.
 * Returns null when no file was sent. Throws RuntimeException with a readable message on errors.
 * SVG is not accepted on purpose (it can carry scripts).
 */
function upload_image(string $field, string $folder, int $maxMb = 8): ?string
{
    $f = $_FILES[$field] ?? null;
    if (!$f || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) {
        // the server's own limit (upload_max_filesize) is often smaller than ours: name the real one
        throw new RuntimeException(__('Файл слишком большой (максимум :n МБ).', ['n' => upload_limit_mb($maxMb)]));
    }
    if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException(__('Файл не загрузился (код ошибки :c).', ['c' => $f['error']]));
    if ($f['size'] > $maxMb * 1024 * 1024) throw new RuntimeException(__('Файл слишком большой (максимум :n МБ).', ['n' => $maxMb]));
    if (!is_uploaded_file($f['tmp_name'])) throw new RuntimeException(__('Файл не загрузился.'));

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ext = UPLOAD_TYPES[$mime] ?? null;
    if (!$ext) throw new RuntimeException(__('Допустимы только изображения JPG, PNG, WEBP, GIF или ICO.'));
    if ($ext !== 'ico' && @getimagesize($f['tmp_name']) === false) throw new RuntimeException(__('Файл не похож на изображение.'));

    $folder = preg_replace('/[^a-z0-9_-]/', '', $folder);
    $dir = PUBLIC_DIR . '/uploads/' . $folder;
    if (!is_dir($dir) && !mkdir($dir, 0775, true)) throw new RuntimeException(__('Не удалось создать папку uploads.'));
    $name = date('Ymd') . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], "$dir/$name")) throw new RuntimeException(__('Не удалось сохранить файл.'));
    shrink_image("$dir/$name", $ext);
    return "uploads/$folder/$name";
}

/* A photo larger than $max points on its long side is made smaller (JPG, PNG, WEBP; needs the GD extension). */
function shrink_image(string $file, string $ext, int $max = 2000): void
{
    if (!in_array($ext, ['jpg', 'png', 'webp'], true) || !function_exists('imagecreatetruecolor')) return;
    $size = @getimagesize($file);
    if (!$size || max($size[0], $size[1]) <= $max) return;
    [$w, $h] = $size;
    // skip pictures that would not fit into the PHP memory limit
    $limit = (int) ini_get('memory_limit');
    if ($limit > 0 && stripos((string) ini_get('memory_limit'), 'M') !== false && $w * $h * 5 > ($limit - 32) * 1048576) return;
    $src = match ($ext) {
        'jpg' => @imagecreatefromjpeg($file),
        'png' => @imagecreatefrompng($file),
        'webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($file) : false,
    };
    if (!$src) return;
    $k = $max / max($w, $h);
    $nw = max(1, (int) round($w * $k));
    $nh = max(1, (int) round($h * $k));
    $dst = imagecreatetruecolor($nw, $nh);
    if ($ext !== 'jpg') {
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
    }
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
    match ($ext) {
        'jpg' => @imagejpeg($dst, $file, 86),
        'png' => @imagepng($dst, $file, 7),
        'webp' => @imagewebp($dst, $file, 86),
    };
    imagedestroy($src);
    imagedestroy($dst);
}

/* Deletes a previously uploaded local file (never touches remote URLs or files outside uploads/). */
function delete_upload(?string $path): void
{
    $path = (string) $path;
    if ($path === '' || !str_starts_with($path, 'uploads/') || str_contains($path, '..')) return;
    $full = PUBLIC_DIR . '/' . $path;
    if (is_file($full)) @unlink($full);
}

/* ---------- orders ---------- */

function order_statuses(): array
{
    return [
        'received'  => ['az' => 'Qəbul edilib',   'en' => 'Received',    'ru' => 'Принят',      'color' => 'sky'],
        'repair'    => ['az' => 'Təmirdədir',     'en' => 'In repair',   'ru' => 'В ремонте',   'color' => 'amber'],
        'waiting'   => ['az' => 'Gözləmədə',      'en' => 'On hold',     'ru' => 'В ожидании',  'color' => 'violet'],
        'returned'  => ['az' => 'Geri qaytarılıb', 'en' => 'Returned',   'ru' => 'Возвращён',   'color' => 'red'],
        'delivered' => ['az' => 'Təhvil verilib', 'en' => 'Handed over', 'ru' => 'Выдан',       'color' => 'green'],
    ];
}

function status_label(?string $status, string $lang = 'az'): string
{
    $s = order_statuses()[$status ?? ''] ?? null;
    return $s ? ($s[$lang] ?? $s['az']) : (string) $status;
}

function generate_order_code(): string
{
    $prefix = strtoupper(preg_replace('/[^A-Za-z0-9-]/', '', setting('order_prefix', 'ALM-')));
    for ($i = 0; $i < 50; $i++) {
        $code = $prefix . random_int(100000, 999999);
        if (!val('SELECT COUNT(*) FROM orders WHERE code = ?', [$code])) return $code;
    }
    return $prefix . strtoupper(bin2hex(random_bytes(4)));
}

function normalize_code(?string $code): string
{
    return strtoupper(preg_replace('/[^A-Za-z0-9-]/', '', (string) $code));
}

/* Finds a customer by phone, or creates one. Updates the stored name if it was empty. */
function find_or_create_customer(string $name, string $phone): int
{
    $norm = normalize_phone($phone);
    if ($norm !== '') {
        $c = row('SELECT * FROM customers WHERE phone_norm = ? ORDER BY id LIMIT 1', [$norm]);
        if ($c) {
            if (trim((string) $c['name']) === '' && $name !== '') update('customers', ['name' => $name, 'updated_at' => now()], (int) $c['id']);
            return (int) $c['id'];
        }
    }
    return insert('customers', ['name' => $name, 'phone' => $phone, 'phone_norm' => $norm, 'note' => '', 'created_at' => now(), 'updated_at' => now()]);
}

/* Waiting reason of an order in each site language: wait_reason holds AZ, wait_reason_en / wait_reason_ru the others. */
function wait_reasons(array $o): array
{
    return [
        'az' => trim((string) ($o['wait_reason'] ?? '')),
        'ru' => trim((string) ($o['wait_reason_ru'] ?? '')),
        'en' => trim((string) ($o['wait_reason_en'] ?? '')),
    ];
}

/* The reason in one language; an empty translation falls back to AZ, then to whichever language has it. */
function wait_reason_in(array $o, string $lang): string
{
    $r = wait_reasons($o);
    if (($r[$lang] ?? '') !== '') return $r[$lang];
    if ($r['az'] !== '') return $r['az'];
    return (string) (array_values(array_filter($r, 'strlen'))[0] ?? '');
}

/* Order as shown to the customer on the tracking page (masked contacts, no internal notes). */
function public_order(string $code, string $lang = 'az'): ?array
{
    $o = row('SELECT o.*, c.name AS cname, c.phone AS cphone FROM orders o LEFT JOIN customers c ON c.id = o.customer_id WHERE o.code = ?', [normalize_code($code)]);
    if (!$o || !empty($o['deleted_at'])) return null; // an order in the trash is not shown to anyone
    $history = [];
    foreach (rows('SELECT status, created_at FROM order_logs WHERE order_id = ? ORDER BY id', [$o['id']]) as $l) {
        $history[] = ['status' => $l['status'], 'label' => status_label($l['status'], $lang), 'date' => fmt_date($l['created_at'], true)];
    }
    return [
        'code' => $o['code'],
        'device' => (string) $o['device'],
        'received_at' => fmt_date($o['received_at']),
        'problem' => (string) $o['problem'],
        'services_done' => (string) $o['services_done'],
        'parts_replaced' => (string) $o['parts_replaced'],
        'total_cost' => $o['total_cost'] !== null && $o['total_cost'] !== '' ? money($o['total_cost']) : '',
        'delivered_at' => $o['delivered_at'] ? fmt_date($o['delivered_at']) : '',
        'status' => $o['status'],
        'status_label' => status_label($o['status'], $lang),
        'wait_reason' => $o['status'] === 'waiting' ? wait_reason_in($o, $lang) : '',
        'customer' => mask_name($o['cname']),
        'phone' => mask_phone($o['cphone']),
        'updated_at' => fmt_date($o['updated_at'], true),
        'history' => $history,
    ];
}

function money(?string $v): string
{
    if ($v === null || $v === '') return '—';
    return number_format((float) $v, 2, '.', ' ') . ' ₼';
}

function fmt_date(?string $d, bool $time = false): string
{
    if (!$d) return '—';
    $ts = strtotime($d);
    return $ts ? date($time ? 'd.m.Y H:i' : 'd.m.Y', $ts) : '—';
}

/* ---------- search ---------- */

/* Pattern for "col LIKE ? ESCAPE '!'" (same syntax in MySQL and SQLite). */
function like(string $s): string
{
    return '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $s) . '%';
}

/* Keeps only http(s), mailto, tel, relative links and anchors (no javascript: etc.). */
function safe_link(?string $u): string
{
    // browsers ignore tabs, newlines and other control characters inside a scheme ("java\tscript:"),
    // so they are removed before the check, not only at the ends
    $u = trim(preg_replace('~[\x00-\x1F\x7F]+~', '', (string) $u));
    if ($u === '') return '';
    // a colon before the first / ? # makes it a scheme, however it is spelled: only these are let through
    if (preg_match('~^[^/?#]*:~', $u) && !preg_match('~^(https?|mailto|tel):~i', $u)) return '';
    return $u;
}

/* ---------- pagination ---------- */

function paginate(int $total, int $perPage = 20): array
{
    $pages = max(1, (int) ceil($total / $perPage));
    $page = min($pages, max(1, (int) ($_GET['page'] ?? 1)));
    return ['page' => $page, 'pages' => $pages, 'per' => $perPage, 'offset' => ($page - 1) * $perPage, 'total' => $total];
}

/* Same URL with some query params replaced. */
function qs(array $replace = []): string
{
    $q = array_merge($_GET, $replace);
    $q = array_filter($q, fn($v) => $v !== null && $v !== '');
    return '?' . http_build_query($q);
}
