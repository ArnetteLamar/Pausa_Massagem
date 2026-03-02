<?php
// services/NotificationService.php

require_once __DIR__ . '/../includes/notifications.php';

class NotificationService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Descobre o ID do admin pelo email (ex: pausa.massagens@gmail.com)
     */
    public function getUserIdByEmail(string $email): int
    {
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        return (int)($stmt->fetchColumn() ?: 0);
    }

    /**
     * Notifica o admin que existe pagamento pendente
     */
    public function notifyAdminPaymentPending(int $adminId, string $method, float $amount, string $reference, string $customerName): void
    {
        if ($adminId <= 0) return;

        notify(
            $this->pdo,
            $adminId,
            "payment_pending",
            "Novo pagamento pendente",
            "Novo pedido ({$method}) no valor de " . number_format($amount, 2, ',', ' ') . "€ por {$customerName}. Ref: {$reference}",
            "admin/payments.php"
        );
    }

    /**
     * Notifica o cliente que o pagamento foi confirmado
     */
    public function notifyUserPaymentApproved(int $userId, string $reference): void
    {
        if ($userId <= 0) return;

        notify(
            $this->pdo,
            $userId,
            "payment_approved",
            "Pagamento confirmado",
            "O seu pagamento (" . $reference . ") foi confirmado com sucesso.",
            "purchases.php"
        );
    }
}
