<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

require_login();
$user = current_user();

$success = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $current = $_POST['current_password'] ?? '';
  $new     = $_POST['new_password'] ?? '';
  $confirm = $_POST['confirm_password'] ?? '';

  if (strlen($new) < 6) $errors[] = 'A nova password deve ter pelo menos 6 caracteres.';
  if ($new !== $confirm) $errors[] = 'As passwords não coincidem.';

  if (empty($errors)) {
    $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
    $stmt->execute([(int)$user['id']]);
    $row = $stmt->fetch();

    if (!$row || !password_verify($current, $row['password_hash'])) {
      $errors[] = 'Password atual incorreta.';
    } else {
      $hash = password_hash($new, PASSWORD_DEFAULT);
      $upd = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
      $upd->execute([$hash, (int)$user['id']]);
      $success = 'Password atualizada com sucesso.';
    }
  }
}

include __DIR__ . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3 mb-0">Alterar password</h1>
  <a href="profile.php" class="btn btn-outline-secondary btn-sm">← Voltar ao perfil</a>
</div>

<?php if ($success): ?>
  <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="card rounded-4 shadow-sm p-4" style="max-width:560px;">
  <form method="post">
    <div class="mb-3">
      <label class="form-label">Password atual</label>
      <input type="password" class="form-control" name="current_password" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Nova password</label>
      <input type="password" class="form-control" name="new_password" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Confirmar nova password</label>
      <input type="password" class="form-control" name="confirm_password" required>
    </div>

    <button class="btn btn-warning text-dark" type="submit">Guardar</button>
  </form>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
