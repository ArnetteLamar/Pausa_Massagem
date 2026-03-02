<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

require_login(); // usa o teu auth.php

$user = current_user();
$userId = (int)$user['id'];


$eventId = isset($_POST['event_id']) ? (int)$_POST['event_id'] : 0;
$qty     = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

if ($eventId <= 0) {
    header('Location: cart.php?error=invalid');

    exit;
}

if ($qty < 1) $qty = 1;
if ($qty > 20) $qty = 20;



// Garantir que o evento existe
$stmt = $pdo->prepare("SELECT id FROM events WHERE id = ?");
$stmt->execute([$eventId]);
if (!$stmt->fetch()) {
    header('Location: cart.php?error=invalid');

    exit;
}

// Se já existe no carrinho, somar quantidade
$stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND event_id = ?");
$stmt->execute([$userId, $eventId]);
$row = $stmt->fetch();

if ($row) {
    $newQty = (int)$row['quantity'] + $qty;
    if ($newQty > 20) $newQty = 20;

    $upd = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $upd->execute([$newQty, (int)$row['id']]);
} else {
    $ins = $pdo->prepare("INSERT INTO cart (user_id, event_id, quantity) VALUES (?, ?, ?)");
    $ins->execute([$userId, $eventId, $qty]);
}

header('Location: cart.php?added=1');
exit;
