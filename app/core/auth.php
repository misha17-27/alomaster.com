<?php
/* Admin authentication. */

const LOGIN_MAX_FAILS = 5;      // failed attempts ...
const LOGIN_WINDOW_MIN = 15;    // ... per this many minutes, per IP

function current_admin(): ?array
{
    static $admin = false;
    if ($admin !== false) return $admin;
    $id = (int) ($_SESSION['admin_id'] ?? 0);
    $admin = $id ? row('SELECT id, email, name, created_at, last_login_at FROM admins WHERE id = ?', [$id]) : null;
    if (!$admin) unset($_SESSION['admin_id']);
    return $admin;
}

function login_blocked(): bool
{
    $since = date('Y-m-d H:i:s', time() - LOGIN_WINDOW_MIN * 60);
    return (int) val('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND success = 0 AND created_at >= ?', [client_ip(), $since]) >= LOGIN_MAX_FAILS;
}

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

function verify_turnstile(string $token): bool
{
    $secret = (string) config('turnstile.secret', '');
    if ($secret === '') return true; // disabled
    if ($token === '') return false;
    $ctx = stream_context_create(['http' => [
        'method' => 'POST', 'timeout' => 8,
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => http_build_query(['secret' => $secret, 'response' => $token, 'remoteip' => client_ip()]),
    ]]);
    $res = @file_get_contents('https://challenges.cloudflare.com/turnstile/v0/siteverify', false, $ctx);
    $j = $res ? json_decode($res, true) : null;
    return !empty($j['success']);
}
