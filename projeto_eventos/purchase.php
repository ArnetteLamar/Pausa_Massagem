<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/i18n.php';

require_login();

$user = current_user();
$userId = (int)($user['id'] ?? 0);

$purchaseId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($purchaseId <= 0) {
  header("Location: purchases.php");
  exit;
}

/**
 * 1) Buscar a compra (só do utilizador logado!)
 */
$stmt = $pdo->prepare("
  SELECT id, user_id, total_amount, status, created_at
  FROM purchases
  WHERE id = ? AND user_id = ?
  LIMIT 1
");
$stmt->execute([$purchaseId, $userId]);
$purchase = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$purchase) {
  header("Location: purchases.php");
  exit;
}

/**
 * 2) Buscar itens da compra
 */
$stmt = $pdo->prepare("
  SELECT
    pi.quantity,
    pi.unit_price,
    e.id AS event_id,
    e.title, e.title_en, e.title_es,
    e.event_date, e.event_time,
    e.location, e.location_en, e.location_es
  FROM purchase_items pi
  JOIN events e ON e.id = pi.event_id
  WHERE pi.purchase_id = ?
  ORDER BY e.event_date ASC, e.event_time ASC
");
$stmt->execute([$purchaseId]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

/**
 * 3) Buscar pagamento ligado à compra (se existir)
 */
$stmt = $pdo->prepare("
  SELECT id, amount, method, status, reference, proof_file, created_at
  FROM payments
  WHERE purchase_id = ?
  ORDER BY id DESC
  LIMIT 1
");
$stmt->execute([$purchaseId]);
$payment = $stmt->fetch(PDO::FETCH_ASSOC);

function badge_status_purchase(string $status): string {
  return match($status) {
    'paid' => 'bg-success',
    'pending' => 'bg-warning text-dark',
    default => 'bg-secondary'
  };
}

function badge_status_payment(?string $status): string {
  $status = $status ?? '';
  return match($status) {
    'approved' => 'bg-success',
    'waiting' => 'bg-info text-dark',
    'pending' => 'bg-warning text-dark',
    'cancelled' => 'bg-danger',
    default => 'bg-secondary'
  };
}

include __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="purchases.php" class="btn btn-outline-secondary btn-sm">← Voltar ao histórico</a>
</div>

<div class="card shadow-sm mb-3">
  <div class="card-body">

    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
      <div>
        <h1 class="h4 mb-1">Detalhe da compra #<?= (int)$purchase['id'] ?></h1>
        <div class="text-white-50 small">
          Criada em: <?= date('d/m/Y H:i', strtotime($purchase['created_at'])) ?>
        </div>
      </div>

      <div class="text-end">
        <span class="badge <?= badge_status_purchase($purchase['status']) ?>">
          <?= htmlspecialchars($purchase['status']) ?>
        </span>
        <div class="mt-2">
          <span class="badge bg-dark">
            Total: <?= number_format((float)$purchase['total_amount'], 2, ',', ' ') ?> €
          </span>
        </div>
      </div>
    </div>

    <hr>

    <?php if ($payment): ?>
      <div class="row g-3">
        <div class="col-md-6">
          <div class="small text-white-50">Referência</div>
          <div class="fw-semibold"><?= htmlspecialchars($payment['reference'] ?? '-') ?></div>
        </div>

        <div class="col-md-3">
          <div class="small text-white-50">Método</div>
          <div class="fw-semibold"><?= htmlspecialchars($payment['method'] ?? '-') ?></div>
        </div>

        <div class="col-md-3">
          <div class="small text-white-50">Estado pagamento</div>
          <div>
            <span class="badge <?= badge_status_payment($payment['status'] ?? '') ?>">
              <?= htmlspecialchars($payment['status'] ?? '-') ?>
            </span>
          </div>
        </div>
      </div>

      <?php if (!empty($payment['proof_file'])): ?>
        <hr>
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
          <div>
            <div class="fw-semibold">Comprovativo</div>
            <div class="text-white-50 small">Enviado pelo cliente</div>
          </div>
          <a class="btn btn-outline-warning btn-sm"
   href="purchase.php?id=<?= (int)$pid ?>">
  Ver detalhe
</a>

          <a class="btn btn-outline-light btn-sm" href="<?= htmlspecialchars($payment['proof_file']) ?>" target="_blank">
            Ver comprovativo
          </a>
        </div>
      <?php endif; ?>

    <?php else: ?>
      <div class="alert alert-info mb-0">
        Ainda não existe pagamento associado a esta compra.
      </div>
    <?php endif; ?>

  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <h2 class="h5 mb-3">Itens</h2>

    <?php if (!$items): ?>
      <div class="alert alert-info mb-0">Não existem itens nesta compra.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
          <thead>
            <tr>
              <th>Evento</th>
              <th>Data</th>
              <th>Local</th>
              <th class="text-center">Qtd</th>
              <th class="text-end">Preço</th>
              <th class="text-end">Subtotal</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($items as $it): ?>
            <?php $sub = (float)$it['unit_price'] * (int)$it['quantity']; ?>
            <tr>
              <td><?= htmlspecialchars(tr_field($it, 'title', $_SESSION['lang'] ?? 'pt')) ?></td>
              <td>
                <?= date('d/m/Y', strtotime($it['event_date'])) ?>
                <?= date('H:i', strtotime($it['event_time'])) ?>
              </td>
              <td><?= htmlspecialchars(tr_field($it, 'location', $_SESSION['lang'] ?? 'pt')) ?></td>
              <td class="text-center"><?= (int)$it['quantity'] ?></td>
              <td class="text-end"><?= number_format((float)$it['unit_price'], 2, ',', ' ') ?> €</td>
              <td class="text-end"><?= number_format($sub, 2, ',', ' ') ?> €</td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
