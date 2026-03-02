<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/i18n.php';

require_login();

$user = current_user();
$userId = (int)$user['id'];

// buscar compras do utilizador
$stmt = $pdo->prepare("
  SELECT id, total_amount, status, created_at
  FROM purchases
  WHERE user_id = ?
  ORDER BY created_at DESC
");
$stmt->execute([$userId]);
$purchases = $stmt->fetchAll(PDO::FETCH_ASSOC);

function badge_status(string $status): string {
  return match($status) {
    'paid' => 'bg-success',
    'pending' => 'bg-warning text-dark',
    default => 'bg-secondary'
  };
}

include __DIR__ . '/includes/header.php';
?>

<h1 class="h3 mb-3">Histórico de compras</h1>

<?php if (!$purchases): ?>
  <div class="alert alert-info">
    Ainda não tens compras registadas.
  </div>
<?php else: ?>
  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-dark align-middle mb-0">
        <thead>
          <tr>
            <th>ID</th>
            <th>Data</th>
            <th>Estado</th>
            <th>Total</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($purchases as $p): ?>
            <tr>
              <td><?= (int)$p['id'] ?></td>
              <td><?= date('d/m/Y H:i', strtotime($p['created_at'])) ?></td>
              <td>
                <span class="badge <?= badge_status($p['status']) ?>">
                  <?= htmlspecialchars($p['status']) ?>
                </span>
              </td>
              <td><?= number_format((float)$p['total_amount'],2,',',' ') ?> €</td>
              <td>
                <a href="purchase.php?id=<?= (int)$p['id'] ?>"
                   class="btn btn-outline-warning btn-sm">
                  Ver detalhe
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
