<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

// Atualizar status (opcional)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['purchase_id'], $_POST['status'])) {
    $purchaseId = (int)$_POST['purchase_id'];
    $status = $_POST['status'];

    $allowed = ['pending', 'paid', 'cancelled'];
    if ($purchaseId > 0 && in_array($status, $allowed, true)) {
        $stmt = $pdo->prepare("UPDATE purchases SET status = ? WHERE id = ?");
        $stmt->execute([$status, $purchaseId]);
        header('Location: purchases_list.php?updated=1');
        exit;
    }
}

// Buscar todas as compras + utilizador + itens
$stmt = $pdo->query("
    SELECT
        p.id AS purchase_id,
        p.total_amount,
        p.status,
        p.created_at,
        u.NAME AS user_name,
        u.email AS user_email,
        e.title AS event_title,
        pi.quantity,
        pi.unit_price
    FROM purchases p
    JOIN users u ON u.id = p.user_id
    JOIN purchase_items pi ON pi.purchase_id = p.id
    JOIN events e ON e.id = pi.event_id
    ORDER BY p.created_at DESC, p.id DESC
");

$rows = $stmt->fetchAll();

// Agrupar por compra
$purchases = [];
foreach ($rows as $r) {
    $pid = (int)$r['purchase_id'];
    if (!isset($purchases[$pid])) {
        $purchases[$pid] = [
            'purchase_id' => $pid,
            'created_at' => $r['created_at'],
            'status' => $r['status'],
            'total_amount' => $r['total_amount'],
            'user_name' => $r['user_name'],
            'user_email' => $r['user_email'],
            'items' => [],
        ];
    }
    $purchases[$pid]['items'][] = $r;
}

function status_badge(string $status): string {
    return match ($status) {
        'paid' => 'bg-success',
        'pending' => 'bg-warning text-dark',
        'cancelled' => 'bg-danger',
        default => 'bg-secondary'
    };
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Admin • Compras</h1>
    <a href="index.php" class="btn btn-outline-secondary btn-sm">Voltar ao painel</a>
</div>

<?php if (isset($_GET['updated'])): ?>
    <div class="alert alert-success">Status atualizado com sucesso.</div>
<?php endif; ?>

<?php if (empty($purchases)): ?>
    <div class="alert alert-info">Ainda não existem compras.</div>
<?php else: ?>
    <?php foreach ($purchases as $p): ?>
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div>
                        <strong>Compra #<?= (int)$p['purchase_id'] ?></strong><br>
                        <small class="text-muted">
                            <?= date('d/m/Y H:i', strtotime($p['created_at'])) ?>
                            • <?= htmlspecialchars($p['user_name']) ?> (<?= htmlspecialchars($p['user_email']) ?>)
                        </small>
                    </div>

                    <div class="text-end">
                        <span class="badge <?= status_badge($p['status']) ?>">
                            <?= htmlspecialchars($p['status']) ?>
                        </span>
                        <div class="mt-1">
                            <span class="badge bg-dark">
                                Total: <?= number_format((float)$p['total_amount'], 2, ',', ' ') ?> €
                            </span>
                        </div>
                    </div>
                </div>

                <div class="table-responsive mb-3">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                        <tr>
                            <th>Evento</th>
                            <th class="text-center">Qtd</th>
                            <th class="text-end">Preço</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($p['items'] as $it): ?>
                            <?php $sub = (float)$it['unit_price'] * (int)$it['quantity']; ?>
                            <tr>
                                <td><?= htmlspecialchars($it['event_title']) ?></td>
                                <td class="text-center"><?= (int)$it['quantity'] ?></td>
                                <td class="text-end"><?= number_format((float)$it['unit_price'], 2, ',', ' ') ?> €</td>
                                <td class="text-end"><?= number_format($sub, 2, ',', ' ') ?> €</td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <form method="post" class="d-flex flex-wrap gap-2 align-items-center">
                    <input type="hidden" name="purchase_id" value="<?= (int)$p['purchase_id'] ?>">

                    <label class="form-label mb-0">Status:</label>
                    <select name="status" class="form-select form-select-sm" style="max-width:200px;">
                        <option value="pending" <?= $p['status'] === 'pending' ? 'selected' : '' ?>>pending</option>
                        <option value="paid" <?= $p['status'] === 'paid' ? 'selected' : '' ?>>paid</option>
                        <option value="cancelled" <?= $p['status'] === 'cancelled' ? 'selected' : '' ?>>cancelled</option>
                    </select>

                    <button class="btn btn-sm btn-primary" type="submit">Atualizar</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
