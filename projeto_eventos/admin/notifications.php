<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';

if (!is_logged_in() || !is_admin()) {
  header("Location: ../login.php");
  exit;
}

$admin = current_user();
$adminId = (int)($admin['id'] ?? 0);

// marcar como lida
if (isset($_GET['read'])) {
  $id = (int)$_GET['read'];
  $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
  $stmt->execute([$id, $adminId]);
  header("Location: notifications.php");
  exit;
}

// marcar todas como lidas
if (isset($_GET['read_all'])) {
  $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
  $stmt->execute([$adminId]);
  header("Location: notifications.php");
  exit;
}

$stmt = $pdo->prepare("
  SELECT id, type, title, message, link, is_read, created_at
  FROM notifications
  WHERE user_id = ?
  ORDER BY created_at DESC
  LIMIT 100
");
$stmt->execute([$adminId]);
$items = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Notificações</h1>
    <a class="btn btn-outline-light btn-sm" href="?read_all=1">Marcar todas como lidas</a>
  </div>

  <?php if (!$items): ?>
    <div class="alert alert-info">Sem notificações.</div>
  <?php else: ?>
    <div class="list-group">
      <?php foreach ($items as $n): ?>
        <div class="list-group-item bg-dark text-white border-secondary border-opacity-25">
          <div class="d-flex justify-content-between align-items-start gap-3">
            <div>
              <div class="fw-semibold">
                <?= htmlspecialchars($n['title']) ?>
                <?php if (!(int)$n['is_read']): ?>
                  <span class="badge bg-warning text-dark ms-2">Novo</span>
                <?php endif; ?>
              </div>

              <div class="small text-white-50 mb-2">
                <?= htmlspecialchars($n['created_at']) ?>
              </div>

              <div><?= nl2br(htmlspecialchars($n['message'])) ?></div>

              <?php if (!empty($n['link'])): ?>
                <div class="mt-2">
                  <a class="btn btn-sm btn-outline-warning" href="../<?= htmlspecialchars($n['link']) ?>">
                    Abrir
                  </a>
                </div>
              <?php endif; ?>
            </div>

            <div class="text-end">
              <?php if (!(int)$n['is_read']): ?>
                <a class="btn btn-sm btn-outline-light" href="?read=<?= (int)$n['id'] ?>">Marcar como lida</a>
              <?php else: ?>
                <span class="text-white-50 small">Lida</span>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
