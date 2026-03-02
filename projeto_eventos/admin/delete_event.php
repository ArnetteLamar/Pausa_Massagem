<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header('Location: events_list.php?message=' . urlencode('ID de evento inválido.'));
    exit;
}

$id = (int) $_GET['id'];

// podes validar se existe primeiro, se quiseres
$stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
$stmt->execute([$id]);

header('Location: events_list.php?message=' . urlencode('Evento apagado com sucesso.'));
exit;
