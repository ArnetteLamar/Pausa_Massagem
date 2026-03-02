<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$supported = ['pt', 'en', 'es'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $supported, true)) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'] ?? 'pt';

$path = __DIR__ . '/../lang/' . $lang . '.php';
if (!file_exists($path)) {
    $path = __DIR__ . '/../lang/pt.php';
}

require_once $path;

if (!function_exists('t')) {
    function t(string $key): string
    {
        global $langStrings;
        return $langStrings[$key] ?? $key;
    }
}
function tr_field(array $row, string $base, string $lang): string {
    $lang = in_array($lang, ['pt','en','es']) ? $lang : 'pt';

    if ($lang === 'pt') {
        return (string)($row[$base] ?? '');
    }

    $k = $base . '_' . $lang; // title_en, description_es...
    $v = $row[$k] ?? '';

    if (is_string($v) && trim($v) !== '') {
        return $v;
    }

    return (string)($row[$base] ?? '');
}
