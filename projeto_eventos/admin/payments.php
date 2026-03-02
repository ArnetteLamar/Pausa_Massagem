<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';

$config = require __DIR__ . '/../config/payments.php';


if (!is_logged_in() || !is_admin()) {
  header("Location: ../login.php");
  exit;
}

$stmt = $pdo->prepare("
  SELECT p.id, p.user_id, p.amount, p.method, p.status, p.created_at,
       p.reference, p.proof_file, p.provider, p.provider_txid,
       u.name, u.email
FROM payments p
JOIN users u ON u.id = p.user_id
ORDER BY p.created_at DESC

");
$stmt->execute();
$payments = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="container py-4">
  <h1 class="h4 mb-3">Pagamentos</h1>

  <div class="card p-3">
    <div class="table-responsive">
      <table class="table table-dark table-hover align-middle mb-0">
        <thead>
          <tr>
            <th>#</th>
            <th>Utilizador</th>
            <th>Método</th>
            <th>Valor</th>
            <th>Ref</th>
            <th>Estado</th>
            <th>Data</th>
            <th>Ações</th>
            <th>Ref</th>
            <th>Provider</th>
            <th>TxID</th>
            <th>Comprovativo</th>

          </tr>
        </thead>
        <tbody>
        <?php foreach ($payments as $p): ?>
          <tr>
            <td><?= (int)$p['id'] ?></td>

            <td>
              <div class="fw-semibold"><?= htmlspecialchars($p['name']) ?></div>
              <div class="small text-white-50"><?= htmlspecialchars($p['email']) ?></div>
            </td>

            <td><?= htmlspecialchars($p['method']) ?></td>
            <td><?= number_format((float)$p['amount'], 2, ',', ' ') ?> €</td>

            <td><?= htmlspecialchars($p['reference'] ?? '') ?></td>

            <td>
              <?php if (!empty($p['proof_file'])): ?>
                <a class="btn btn-sm btn-outline-info" target="_blank"
                   href="../<?= htmlspecialchars($p['proof_file']) ?>">
                  Ver
                </a>
              <?php else: ?>
                —
              <?php endif; ?>
            </td>

            <td><?= htmlspecialchars($p['status']) ?></td>
            <td><?= htmlspecialchars($p['created_at']) ?></td>

            <td>
              <?php if ($p['status'] === 'pending'): ?>
                <a href="approve_payment.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-success">
                  Aprovar
                </a>
              <?php else: ?>
                <span class="badge bg-success">Confirmado</span>
              <?php endif; ?>
            </td>

          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
