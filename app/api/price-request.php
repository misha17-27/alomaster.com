<?php
/*
 * Price request form handler: POST /api/price-request
 * POST device, problem, name, phone, message, lang (+ honeypot "website").
 * AJAX (Accept: application/json or X-Requested-With) gets JSON; a normal form post is redirected back with ?sorgu=ok|err.
 */
require_once dirname(__DIR__) . '/bootstrap.php';

header('X-Content-Type-Options: nosniff');
$lang = in_array($_POST['lang'] ?? '', LANGS, true) ? $_POST['lang'] : current_lang();

function respond(bool $ok, string $msg, int $code = 200): never
{
    $ajax = str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json') || !empty($_SERVER['HTTP_X_REQUESTED_WITH']);
    if ($ajax) json_out(['ok' => $ok, 'message' => $msg], $code);
    $back = (string) ($_SERVER['HTTP_REFERER'] ?? '');
    $host = (string) ($_SERVER['HTTP_HOST'] ?? '');
    if ($back === '' || parse_url($back, PHP_URL_HOST) !== parse_url('//' . $host, PHP_URL_HOST)) $back = url('');
    $back = preg_replace('/([?&])sorgu=[^&#]*&?/', '$1', strtok($back, '#'));
    redirect(rtrim($back, '?&') . (str_contains($back, '?') ? '&' : '?') . 'sorgu=' . ($ok ? 'ok' : 'err') . '#qiymet');
}

if (!is_post()) respond(false, 'POST only', 405);

// bots fill hidden fields; pretend success
if (post('website') !== '') respond(true, t('form.ok', $lang));

$data = [
    'device'  => str_cut(post('device') ?: post('texnika'), 250),
    'problem' => str_cut(post('problem'), 5000),
    'name'    => str_cut(post('name') ?: post('ad'), 190),
    'phone'   => str_cut(post('phone') ?: post('telefon'), 60),
    'message' => str_cut(post('message') ?: post('mesaj'), 5000),
];
if ($data['name'] === '' || strlen(normalize_phone($data['phone'])) < 7 || ($data['problem'] === '' && $data['message'] === '')) {
    respond(false, t('form.err', $lang), 422);
}
if (rate_limited('price', 5, 10)) respond(false, t('form.limit', $lang), 429);
// Cloudflare Turnstile, when it is switched on in Admin → Security
if (!verify_turnstile(post('cf-turnstile-response'))) respond(false, t('form.captcha', $lang), 422);

$id = insert('price_requests', $data + ['lang' => $lang, 'status' => 'new', 'admin_note' => '', 'ip' => client_ip(), 'order_id' => 0, 'created_at' => now()]);

// e-mail notification (Admin → Mail (SMTP)); the request is saved even if the letter is not sent
$to = setting('notify_email');
if ($to && filter_var($to, FILTER_VALIDATE_EMAIL)) {
    $body = "Yeni qiymət sorğusu #$id\n\nAd: {$data['name']}\nTelefon: {$data['phone']}\nTexnika: {$data['device']}\nProblem: {$data['problem']}\nMətn: {$data['message']}\nDil: $lang\n\n"
        . site_origin() . url('admin/index.php?section=requests&action=view&id=' . $id) . "\n";
    send_mail($to, "Qiymət sorğusu #$id — {$data['name']}", $body);
}

respond(true, t('form.ok', $lang));
