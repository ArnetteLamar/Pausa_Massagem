<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/i18n.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: events.php');
    exit;
}

$stmt = $pdo->prepare("
  SELECT id,
         title, title_en, title_es,
         category,
         description, description_en, description_es,
         location, location_en, location_es,
         event_date, event_time, ticket_price
  FROM events
  WHERE id = ?
");
$stmt->execute([$id]);
$event = $stmt->fetch();

if (!$event) {
    header('Location: events.php');
    exit;
}

include __DIR__ . '/includes/header.php';

$lang = $_SESSION['lang'] ?? 'pt';
$file = __DIR__ . "/pages/event_details.$lang.php";
if (!file_exists($file)) {
    $file = __DIR__ . "/pages/event_details.pt.php";
}
include $file;

include __DIR__ . '/includes/footer.php';
