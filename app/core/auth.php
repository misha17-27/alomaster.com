<?php
/* Admin authentication. */

const LOGIN_MAX_FAILS = 5;      // failed attempts ...
const LOGIN_WINDOW_MIN = 15;    // ... per this many minutes, per IP

/* Roles of admin panel users. */
const ADMIN_ROLES = ['admin' => 'Администратор', 'manager' => 'Менеджер', 'editor' => 'Редактор'];

/* Sections each role may open; 'admin' opens everything. */
const ROLE_SECTIONS = [
    'manager' => ['dashboard', 'orders', 'customers', 'requests', 'pages', 'media', 'slides', 'services', 'partners', 'texts', 'profile'],
    'editor'  => ['pages', 'media', 'slides', 'services', 'partners', 'texts', 'profile'],
];

function current_admin(): ?array
{
    static $admin = false;
    if ($admin !== false) return $admin;
    $id = (int) ($_SESSION['admin_id'] ?? 0);
    // SELECT *: also works on a database made before the "role" column existed
    $admin = $id ? row('SELECT * FROM admins WHERE id = ?', [$id]) : null;
    if ($admin) {
        unset($admin['password_hash']);
        $admin['role'] = isset(ADMIN_ROLES[$admin['role'] ?? '']) ? $admin['role'] : 'admin';
    } else {
        unset($_SESSION['admin_id']);
    }
    return $admin;
}

function admin_role(): string
{
    return current_admin()['role'] ?? '';
}

function can_open(string $section): bool
{
    $role = admin_role();
    return $role === 'admin' || in_array($section, ROLE_SECTIONS[$role] ?? [], true);
}

/* First section the user may open (start page after login). */
function home_section(): string
{
    return admin_role() === 'admin' ? 'dashboard' : (ROLE_SECTIONS[admin_role()][0] ?? 'profile');
}

/* Login of a panel user: an e-mail, or latin letters / digits / . _ - (3–60 chars), e.g. "anar". */
function valid_login(string $login): bool
{
    return (bool) filter_var($login, FILTER_VALIDATE_EMAIL) || preg_match('~^[a-z0-9][a-z0-9._-]{2,59}$~', $login);
}

function login_blocked(): bool
{
    $since = date('Y-m-d H:i:s', time() - LOGIN_WINDOW_MIN * 60);
    return (int) val('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND success = 0 AND created_at >= ?', [client_ip(), $since]) >= LOGIN_MAX_FAILS;
}

/* $email: the user's login, an e-mail or a short latin name. */
function attempt_login(string $email, string $password): bool
{
    $email = mb_strtolower(trim($email));
    $a = row('SELECT * FROM admins WHERE LOWER(email) = ?', [$email]);
    // verify against a dummy hash too, so response time does not reveal whether the e-mail exists
    $ok = password_verify($password, $a['password_hash'] ?? '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG');
    insert('login_attempts', ['ip' => client_ip(), 'email' => str_cut($email, 190), 'success' => $ok && $a ? 1 : 0, 'created_at' => now()]);
    if (!$ok || !$a) return false;

    if (password_needs_rehash($a['password_hash'], PASSWORD_DEFAULT)) {
        update('admins', ['password_hash' => password_hash($password, PASSWORD_DEFAULT)], (int) $a['id']);
    }
    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int) $a['id'];
    $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    update('admins', ['last_login_at' => now()], (int) $a['id']);
    return true;
}

function logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', ['expires' => time() - 42000, 'path' => $p['path'], 'secure' => $p['secure'], 'httponly' => true, 'samesite' => 'Lax']);
    }
    session_destroy();
}

/*
 * Cloudflare Turnstile keys: [site key, secret], from Admin → Security, else from config/config.php.
 * Both are needed; with one of them missing the check is off: ['', ''].
 */
function turnstile_keys(): array
{
    $site = trim(setting('turnstile_site'));
    $secret = trim(setting('turnstile_secret'));
    if ($site === '' && $secret === '') {
        $site = trim((string) config('turnstile.site_key', ''));
        $secret = trim((string) config('turnstile.secret', ''));
    }
    return $site !== '' && $secret !== '' ? [$site, $secret] : ['', ''];
}

/* Asks Cloudflare whether the token from the widget is valid: ['ok' => bool, 'codes' => [error codes]]. */
function turnstile_check(string $secret, string $token): array
{
    if ($token === '') return ['ok' => false, 'codes' => ['missing-input-response']];
    $ctx = stream_context_create(['http' => [
        'method' => 'POST', 'timeout' => 8, 'ignore_errors' => true,
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => http_build_query(['secret' => $secret, 'response' => $token, 'remoteip' => client_ip()]),
    ]]);
    $res = @file_get_contents('https://challenges.cloudflare.com/turnstile/v0/siteverify', false, $ctx);
    $j = $res ? json_decode($res, true) : null;
    if (!is_array($j)) return ['ok' => false, 'codes' => ['no-answer']];
    return ['ok' => !empty($j['success']), 'codes' => array_values((array) ($j['error-codes'] ?? []))];
}

function verify_turnstile(string $token): bool
{
    [, $secret] = turnstile_keys();
    if ($secret === '') return true; // switched off
    return turnstile_check($secret, $token)['ok'];
}
