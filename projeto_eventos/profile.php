<?php
$lang = $_GET['lang'] ?? 'pt';
$lang = in_array($lang, ['pt','en','es'], true) ? $lang : 'pt';

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/i18n.php';

$file = __DIR__ . "/pages/profile.$lang.php";
if (!file_exists($file)) $file = __DIR__ . "/pages/profile.pt.php";

include $file;
