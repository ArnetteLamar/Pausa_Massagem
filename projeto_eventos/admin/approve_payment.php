<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/notifications.php';

if (!is_logged_in() || !is_admin()) {
  header("Location: ../login.php");
  exit;
}

$paymentId = (int)($_GET['id'] ?? 0);
if ($paymentId <= 0) {
  header("Location: payments.php");
  exit;
}

$stmt = $pdo->prepare("SELECT * FROM payments WHERE id = ?");
$stmt->execute([$paymentId]);
$payment = $stmt->fetch();

if (!$payment) {
  header("Location: payments.php");
  exit;
}

try {
 $pdo->beginTransaction();

$pdo->prepare("UPDATE payments SET status='approved' WHERE id=?")
    ->execute([$id]);

$pdo->prepare("
   UPDATE purchases 
   SET status='paid'
   WHERE id = (SELECT purchase_id FROM payments WHERE id=?)
")->execute([$id]);

$pdo->commit();


  // notificar cliente
  notify(
    $pdo,
    (int)$payment['user_id'],
    "payment_approved",
    "Pagamento confirmado",
    "O seu pagamento (" . ($payment['reference'] ?? '') . ") foi confirmado. Obrigado!",
    "purchases.php"
  );

  $pdo->commit();
} catch (Throwable $e) {
  if ($pdo->inTransaction()) $pdo->rollBack();
}

header("Location: payments.php");
exit;
