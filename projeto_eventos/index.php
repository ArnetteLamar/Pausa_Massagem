<?php
require_once __DIR__ . '/includes/i18n.php';
include __DIR__ . '/includes/header.php'; 

$lang = $_SESSION['lang'] ?? 'pt';

$file = __DIR__ . "/pages/index.$lang.php";
if (!file_exists($file)) {
    $file = __DIR__ . "/pages/index.pt.php";
}

include $file;


include __DIR__ . '/includes/footer.php';

