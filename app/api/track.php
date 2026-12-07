<?php
/*
 * Public tracking lookup.
 * GET /api/track?kod=ALM-123456&lang=az  ->  JSON { ok, order: {...} } or { ok: false, error }
 * The customer's name and phone are masked; internal notes are never returned.
 */
require_once dirname(__DIR__) . '/bootstrap.php';

header('X-Content-Type-Options: nosniff');
$lang = current_lang();
$code = $_GET['kod'] ?? $_GET['code'] ?? '';
$code = normalize_code(is_string($code) ? $code : ''); // ?kod[]= is not a code

if ($code === '' || strlen($code) > 40) json_out(['ok' => false, 'error' => t('trk.notfound', $lang)], 400);
if (rate_limited('track', 30, 10)) json_out(['ok' => false, 'error' => t('trk.limit', $lang)], 429);

$order = public_order($code, $lang);
if (!$order) json_out(['ok' => false, 'error' => t('trk.notfound', $lang)], 404);
json_out(['ok' => true, 'order' => $order]);
