<?php
/*
 * Languages.
 *  - Site content: az / en / ru. Texts live in the `texts` table, multilingual records use *_az/_en/_ru columns.
 *  - Admin UI: ru / az / en. Strings are written in Russian in the code: __('Сохранить'); app/admin/lang/az.php and en.php
 *    map them to Azerbaijani and English (same keys in both files).
 */

/* ---------- site ---------- */

/* The language comes from the address: /xidmetler = az, /en/xidmetler = en, /ru/xidmetler = ru (set by the router). */
function set_lang(?string $lang): string
{
    return $GLOBALS['site_lang'] = in_array($lang, LANGS, true) ? $lang : 'az';
}

function current_lang(): string
{
    return $GLOBALS['site_lang'] ?? 'az';
}

function texts_all(): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (rows('SELECT tkey, az, en, ru FROM texts') as $r) $cache[$r['tkey']] = $r;
    }
    return $cache;
}

/* Text by key in the current language, falls back to az, then to the key itself. */
function t(string $key, ?string $lang = null): string
{
    $lang ??= current_lang();
    $r = texts_all()[$key] ?? null;
    if (!$r) {
        // key added in a newer version and not yet in the database: use the built-in text
        require_once ROOT . '/database/seed.php';
        $s = seed_texts()[$key] ?? null;
        if (!$s) return $key;
        $r = ['az' => $s[0], 'en' => $s[1], 'ru' => $s[2]];
    }
    return (string) (($r[$lang] ?? '') !== '' ? $r[$lang] : $r['az']);
}

/* Multilingual column of a record: loc($service, 'title') -> title_en, falls back to title_az. */
function loc(array $row, string $field, ?string $lang = null): string
{
    $lang ??= current_lang();
    $v = (string) ($row["{$field}_{$lang}"] ?? '');
    return $v !== '' ? $v : (string) ($row["{$field}_az"] ?? '');
}

/* Escapes text but keeps the editor markers: <1>…</1> (highlight) and <br>. */
function rich(string $s, string $class = 'hl'): string
{
    $s = e($s);
    $s = preg_replace('~&lt;br\s*/?&gt;~i', '<br>', $s);
    return preg_replace('~&lt;(\d)&gt;(.*?)&lt;/\1&gt;~s', '<span class="' . e($class) . ' ' . e($class) . '-$1">$2</span>', $s);
}

/* ---------- admin UI ---------- */

/* Languages of the admin panel, in the order of its switcher; Russian is the source language of the code. */
const ADMIN_LANGS = ['ru', 'az', 'en'];

function admin_lang(): string
{
    $l = $_SESSION['alang'] ?? $_COOKIE['alm_alang'] ?? 'ru';
    return in_array($l, ADMIN_LANGS, true) ? $l : 'ru';
}

function __(string $ru, array $repl = []): string
{
    static $dicts = [];
    $s = $ru;
    $l = admin_lang();
    if ($l !== 'ru') {
        $file = APP_DIR . "/admin/lang/$l.php";
        $dicts[$l] ??= is_file($file) ? require $file : [];
        $s = $dicts[$l][$ru] ?? $ru;
    }
    foreach ($repl as $k => $v) $s = str_replace(':' . $k, (string) $v, $s);
    return $s;
}
