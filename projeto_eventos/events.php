<?php


require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/i18n.php';

if (isset($_GET['lang'])) {
  $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'pt';

$q        = trim($_GET['q'] ?? '');
$date     = trim($_GET['date'] ?? '');
$category = trim($_GET['category'] ?? '');

/* Query */
$sql = "SELECT id,
               title, title_en, title_es,
               category,
               description, description_en, description_es,
               location, location_en, location_es,
               event_date, event_time, ticket_price
        FROM events
        WHERE 1=1";
$params = [];

if ($q !== '') {
  $sql .= " AND (
      title LIKE ? OR title_en LIKE ? OR title_es LIKE ?
      OR description LIKE ? OR description_en LIKE ? OR description_es LIKE ?
      OR location LIKE ? OR location_en LIKE ? OR location_es LIKE ?
  )";
  $like = "%{$q}%";
  $params = array_merge($params, [$like,$like,$like,$like,$like,$like,$like,$like,$like]);
}

if ($date !== '') {
  $sql .= " AND event_date = ?";
  $params[] = $date;
}

if ($category !== '') {
  $sql .= " AND category = ?";
  $params[] = $category;
}

$sql .= " ORDER BY category ASC, event_date ASC, event_time ASC";

try {
  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  die("ERRO SQL: " . $e->getMessage());
}

/* Normalização */
foreach ($events as &$ev) {
  $ev['category'] = trim($ev['category'] ?? '');
}
unset($ev);

/* Listas */
$categories = [
  '' => 'ALL',
  'Retiro Yoga' => 'Retiro Yoga',
  'Auto Massagem' => 'Auto Massagem',
  'Master 2' => 'Master 2',
  'Introdução Massagem' => 'Introdução Massagem',
];

$labels = [
  '' => ['pt'=>'Todas', 'en'=>'All', 'es'=>'Todas'],
  'Retiro Yoga' => ['pt'=>'Retiro de Yoga', 'en'=>'Yoga Retreat', 'es'=>'Retiro de Yoga'],
  'Auto Massagem' => ['pt'=>'Masterclass Auto', 'en'=>'Self-Massage Masterclass', 'es'=>'Masterclass Auto'],
  'Master 2' => ['pt'=>'Masterclass a 2', 'en'=>'Partner Masterclass', 'es'=>'Masterclass en pareja'],
  'Introdução Massagem' => ['pt'=>'Formação', 'en'=>'Training', 'es'=>'Formación'],
];

function label_for(string $cat, array $labels, string $lang): string {
  $cat = trim($cat);
  if (!isset($labels[$cat])) return $cat;
  return $labels[$cat][$lang] ?? $labels[$cat]['pt'] ?? $cat;
}

function fmt_date(string $ymd, string $lang): string {
  $ts = strtotime($ymd);
  if (!$ts) return $ymd;
  return date('d/m/Y', $ts);
}

function fmt_time(?string $hms): string {
  if (!$hms) return '';
  $ts = strtotime($hms);
  if (!$ts) return $hms;
  return date('H:i', $ts);
}

/* Agrupar por categoria */
$groupedEvents = [];
foreach ($events as $ev) {
  $cat = $ev['category'] ?: 'Outros';
  $groupedEvents[$cat][] = $ev;
}

/* Render */
include __DIR__ . '/includes/header.php';

$file = __DIR__ . "/pages/events.$lang.php";
if (!file_exists($file)) $file = __DIR__ . "/pages/events.pt.php";
include $file;

include __DIR__ . '/includes/footer.php';
