<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

require_login();

$user = current_user();
$userId = (int)($user['id'] ?? 0);

// manter idioma
$lang = $_GET['lang'] ?? ($_POST['lang'] ?? 'pt');

$cartId = isset($_POST['cart_id']) ? (int)$_POST['cart_id'] : 0;
$action = $_POST['action'] ?? '';

if ($cartId <= 0 || !in_array($action, ['inc', 'dec'], true)) {
  header('Location: cart.php?lang=' . urlencode($lang));
  exit;
}

// buscar item do carrinho do próprio user
$stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE id = ? AND user_id = ?");
$stmt->execute([$cartId, $userId]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
  header('Location: cart.php?lang=' . urlencode($lang));
  exit;
}

$qty = (int)$row['quantity'];

if ($action === 'inc') $qty++;
if ($action === 'dec') $qty--;

// limite
if ($qty > 20) $qty = 20;

// ✅ se descer abaixo de 1, remove item
if ($qty < 1) {
  $del = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
  $del->execute([$cartId, $userId]);

  header('Location: cart.php?lang=' . urlencode($lang));
  exit;
}

// atualizar quantidade
$upd = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
$upd->execute([$qty, $cartId, $userId]);

header('Location: cart.php?lang=' . urlencode($lang));
exit;
