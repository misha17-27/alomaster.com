<?php
/*
 * Languages.
 *  - Site content: az / en / ru. Texts live in the `texts` table, multilingual records use *_az/_en/_ru columns.
 *  - Admin UI: ru / az. Strings are written in Russian in the code: __('Сохранить'); admin/lang/az.php maps them to Azerbaijani.
 */

/* ---------- site ---------- */

function current_lang(): string
{
    static $lang = null;
    if ($lang) return $lang;
    $l = $_GET['lang'] ?? $_COOKIE['alm_lang'] ?? 'az';
    $lang = in_array($l, LANGS, true) ? $l : 'az';
    if (isset($_GET['lang']) && !headers_sent()) {
        setcookie('alm_lang', $lang, ['expires' => time() + 31536000, 'path' => (base_url() ?: '') . '/', 'samesite' => 'Lax']);
    }
    return $lang;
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
    if (!$r) return $key;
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

function admin_lang(): string
{
    $l = $_SESSION['alang'] ?? $_COOKIE['alm_alang'] ?? 'ru';
    return in_array($l, ['ru', 'az'], true) ? $l : 'ru';
}

function __(string $ru, array $repl = []): string
{
    static $dict = null;
    $s = $ru;
    if (admin_lang() === 'az') {
        $dict ??= is_file(ROOT . '/admin/lang/az.php') ? require ROOT . '/admin/lang/az.php' : [];
        $s = $dict[$ru] ?? $ru;
    }
    foreach ($repl as $k => $v) $s = str_replace(':' . $k, (string) $v, $s);
    return $s;
}
