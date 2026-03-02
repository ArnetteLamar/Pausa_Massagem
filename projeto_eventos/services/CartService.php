<?php
// services/CartService.php

class CartService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Vai buscar os itens do carrinho do user (BD)
     * Agora devolve eventos + serviços.
     *
     * Campos:
     * - cart_id, quantity
     * - type: 'event' | 'service'
     * - item_id
     * - name
     * - unit_price
     */
    public function getItems(int $userId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT
              c.id AS cart_id,
              c.quantity,

              c.event_id,
              e.title AS event_title,
              e.ticket_price AS event_price,

              c.service_id,
              s.name AS service_name,
              s.price AS service_price

            FROM cart c
            LEFT JOIN events e   ON e.id = c.event_id
            LEFT JOIN services s ON s.id = c.service_id
            WHERE c.user_id = ?
            ORDER BY c.id DESC
        ");
        $stmt->execute([$userId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        // Normalizar para um formato único (checkout/pagamento fica simples)
        $items = [];
        foreach ($rows as $r) {
            $isEvent = !empty($r['event_id']);

            $items[] = [
                'cart_id'    => (int)$r['cart_id'],
                'quantity'   => max(1, (int)$r['quantity']),
                'type'       => $isEvent ? 'event' : 'service',
                'item_id'    => $isEvent ? (int)$r['event_id'] : (int)$r['service_id'],
                'name'       => $isEvent ? ($r['event_title'] ?? 'Evento') : ($r['service_name'] ?? 'Serviço'),
                'unit_price' => $isEvent ? (float)($r['event_price'] ?? 0) : (float)($r['service_price'] ?? 0),
            ];
        }

        return $items;
    }

    public function clear(int $userId): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$userId]);
    }

    public function calcTotal(array $items): float
    {
        $total = 0.0;
        foreach ($items as $it) {
            $qty = max(1, (int)($it['quantity'] ?? 1));
            $price = max(0, (float)($it['unit_price'] ?? 0));
            $total += ($price * $qty);
        }
        return $total;
    }
}
