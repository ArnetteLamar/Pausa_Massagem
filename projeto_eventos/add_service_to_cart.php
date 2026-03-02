<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

require_login();

$user = current_user();
$userId = (int)($user['id'] ?? 0);

$serviceId = isset($_POST['service_id']) ? (int)$_POST['service_id'] : 0;
$qty       = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

if ($serviceId <= 0) { header('Location: massagem.php'); exit; }
if ($qty < 1) $qty = 1;
if ($qty > 20) $qty = 20;

/* confirmar serviço existe e está ativo */
$stmt = $pdo->prepare("SELECT id FROM services WHERE id = ? AND is_active = 1");
$stmt->execute([$serviceId]);
if (!$stmt->fetch()) {
  $_SESSION['flash_error'] = "Serviço inválido ou inativo.";
  header('Location: massagem.php');
  exit;
}

/* se já existe no carrinho, soma */
$stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND service_id = ? AND event_id IS NULL");
$stmt->execute([$userId, $serviceId]);
$row = $stmt->fetch();

if ($row) {
  $newQty = (int)$row['quantity'] + $qty;
  if ($newQty > 20) $newQty = 20;

  $upd = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
  $upd->execute([$newQty, (int)$row['id']]);
} else {
  $ins = $pdo->prepare("INSERT INTO cart (user_id, event_id, service_id, quantity) VALUES (?, NULL, ?, ?)");
  $ins->execute([$userId, $serviceId, $qty]);
}

$_SESSION['flash_success'] = "Item adicionado ao carrinho!";
$lang = $_GET['lang'] ?? 'pt';
header("Location: cart.php?lang=" . urlencode($lang));

exit;
