<?php
// eupago_webhook.php

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/notifications.php';

// ✅ 1) Ler body JSON
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

// Log simples (opcional) para debug
// file_put_contents(__DIR__ . '/logs/eupago_webhook.log', date('c')." ".$raw.PHP_EOL, FILE_APPEND);

// ✅ 2) Validar payload básico
if (!is_array($data)) {
  http_response_code(400);
  echo "Invalid JSON";
  exit;
}

/**
 * A euPago pode enviar campos diferentes dependendo do evento.
 * Normalmente vais ter algo como:
 * - reference / identifier (a tua referência PM-YYYY-000001)
 * - status (paid/confirmed/etc)
 * - transaction_id / id
 *
 * Como pode variar, usamos fallback.
 */
$reference = $data['reference'] ?? $data['identifier'] ?? $data['payment_reference'] ?? null;
$status    = strtolower((string)($data['status'] ?? $data['state'] ?? ''));
$txid      = $data['transaction_id'] ?? $data['id'] ?? null;

// ✅ 3) Se não tiver referência, tentamos pelo txid
if (!$reference && !$txid) {
  http_response_code(200);
  echo "OK (ignored: no reference/txid)";
  exit;
}

// ✅ 4) Decidir quando marcar como pago
// Ajusta se a euPago usar outro texto. Normalmente "paid" / "success" / "confirmed".
$isPaid = in_array($status, ['paid', 'success', 'confirmed', 'complete', 'completed'], true);

if (!$isPaid) {
  // Se quiseres, podes guardar estado pendente/cancelado aqui
  http_response_code(200);
  echo "OK (ignored: not paid)";
  exit;
}

try {
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $pdo->beginTransaction();

  // ✅ 5) Buscar payment
  if ($reference) {
    $stmt = $pdo->prepare("SELECT * FROM payments WHERE reference = ? LIMIT 1");
    $stmt->execute([$reference]);
  } else {
    $stmt = $pdo->prepare("SELECT * FROM payments WHERE provider='eupago' AND provider_txid = ? LIMIT 1");
    $stmt->execute([(string)$txid]);
  }

  $payment = $stmt->fetch();

  if (!$payment) {
    $pdo->rollBack();
    http_response_code(200);
    echo "OK (payment not found)";
    exit;
  }

  // ✅ 6) Atualizar payment
  $up = $pdo->prepare("UPDATE payments SET status='approved', approved_at=NOW() WHERE id=?");
  $up->execute([(int)$payment['id']]);

  // ✅ 7) Atualizar purchase (se existir)
  if (!empty($payment['purchase_id'])) {
    $up2 = $pdo->prepare("UPDATE purchases SET status='paid' WHERE id=?");
    $up2->execute([(int)$payment['purchase_id']]);
  }

  // ✅ 8) Notificar utilizador
  notify(
    $pdo,
    (int)$payment['user_id'],
    "payment_approved",
    "Pagamento confirmado",
    "O seu pagamento (" . ($payment['reference'] ?? '') . ") foi confirmado com sucesso.",
    "purchases.php"
  );

  $pdo->commit();

  http_response_code(200);
  echo "OK";

} catch (Throwable $e) {
  if ($pdo->inTransaction()) $pdo->rollBack();
  http_response_code(500);
  echo "ERROR";
}
