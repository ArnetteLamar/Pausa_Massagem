<?php
// services/PaymentService.php

class PaymentService
{
    private PDO $pdo;
    private array $config;

    public function __construct(PDO $pdo, array $config)
    {
        $this->pdo = $pdo;
        $this->config = $config;
    }

    public function createPendingOrder(int $userId, array $items, string $method, ?string $proofPath = null): array
    {
        if (!in_array($method, ['mbway', 'paypal', 'transferencia'], true)) {
            throw new Exception("Método inválido.");
        }
        if (empty($items)) {
            throw new Exception("Carrinho vazio.");
        }

        foreach ($items as $it) {
            if (
                empty($it['type']) ||
                !in_array($it['type'], ['event', 'service'], true) ||
                !isset($it['item_id'], $it['quantity'], $it['unit_price'])
            ) {
                throw new Exception("Item inválido no carrinho.");
            }
        }

        $total = 0.0;
        foreach ($items as $it) {
            $qty = max(1, (int)$it['quantity']);
            $price = max(0, (float)$it['unit_price']);
            $total += ($price * $qty);
        }

        $this->pdo->beginTransaction();

        try {
            // 1) Purchase pending
            $insPurchase = $this->pdo->prepare("
                INSERT INTO purchases (user_id, total_amount, status, created_at)
                VALUES (?, ?, 'pending', NOW())
            ");
            $insPurchase->execute([$userId, $total]);
            $purchaseId = (int)$this->pdo->lastInsertId();

            // 2) Items (event_id OU service_id)
            $insItem = $this->pdo->prepare("
                INSERT INTO purchase_items (purchase_id, event_id, service_id, quantity, unit_price)
                VALUES (?, ?, ?, ?, ?)
            ");

            foreach ($items as $it) {
                $isEvent = ($it['type'] === 'event');
                $eventId = $isEvent ? (int)$it['item_id'] : null;
                $serviceId = $isEvent ? null : (int)$it['item_id'];

                $qty = max(1, (int)$it['quantity']);
                $price = max(0, (float)$it['unit_price']);

                $insItem->execute([
                    $purchaseId,
                    $eventId,
                    $serviceId,
                    $qty,
                    $price,
                ]);
            }

            // 3) Payment (criamos como pending)
            $insPay = $this->pdo->prepare("
                INSERT INTO payments (user_id, purchase_id, event_id, amount, method, status, created_at)
                VALUES (?, ?, 0, ?, ?, 'pending', NOW())
            ");
            $insPay->execute([$userId, $purchaseId, $total, $method]);
            $paymentId = (int)$this->pdo->lastInsertId();

            // 4) Reference
            $reference = 'PM-' . date('Y') . '-' . str_pad((string)$paymentId, 6, '0', STR_PAD_LEFT);

            // 5) Guardar reference + comprovativo + status final
            $status = ($method === 'mbway') ? 'waiting' : 'pending';

            $up = $this->pdo->prepare("
                UPDATE payments
                SET reference = ?, proof_file = ?, status = ?
                WHERE id = ?
            ");
            $up->execute([$reference, $proofPath, $status, $paymentId]);

            $this->pdo->commit();

            return [
                'purchase_id' => $purchaseId,
                'payment_id' => $paymentId,
                'reference' => $reference,
                'method' => $method,
                'total' => $total,
            ];
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }

    public function markPaid(int $paymentId): void
    {
        $this->pdo->beginTransaction();

        try {
            $stmt = $this->pdo->prepare("SELECT id, user_id, purchase_id, reference FROM payments WHERE id=?");
            $stmt->execute([$paymentId]);
            $payment = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$payment) {
                throw new Exception("Pagamento não encontrado.");
            }

            $up = $this->pdo->prepare("UPDATE payments SET status='approved', approved_at=NOW() WHERE id=?");
            $up->execute([$paymentId]);

            if (!empty($payment['purchase_id'])) {
                $up2 = $this->pdo->prepare("UPDATE purchases SET status='paid' WHERE id=?");
                $up2->execute([(int)$payment['purchase_id']]);
            }

            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $e;
        }
    }

    public function normalizePtPhone(?string $raw): string
    {
        $phone = preg_replace('/\D+/', '', (string)$raw);
        if (!preg_match('/^[0-9]{9}$/', $phone)) {
            throw new Exception("Número inválido. Usa 9 dígitos (ex: 912345678).");
        }
        return $phone;
    }

    public function requestMbWay(string $phone, float $amount, string $reference): array
    {
        // MOCK: quando tiveres credenciais, substituis por chamada real (cURL) à ifthenpay
        return [
            'provider' => 'ifthenpay',
            'status' => 'pending',
            'message' => "Pedido MB WAY preparado (aguarda API real).",
            'reference' => $reference,
            'phone' => $phone,
            'amount' => $amount,
        ];
    }
}
