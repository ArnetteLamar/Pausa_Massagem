<?php
function notify(PDO $pdo, ?int $userId, string $type, string $title, string $message, ?string $link = null): void
{
    $stmt = $pdo->prepare("
        INSERT INTO notifications (user_id, type, title, message, link)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$userId, $type, $title, $message, $link]);
}
