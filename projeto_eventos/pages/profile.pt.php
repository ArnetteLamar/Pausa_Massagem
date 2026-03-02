<?php
require_login();

$user = current_user();
$lang = $_GET['lang'] ?? 'pt';

$errors = [];
$successMsg = null;

$stmt = $pdo->prepare("SELECT id, name, email, phone, bio, created_at FROM users WHERE id = ?");
$stmt->execute([(int)($user['id'] ?? 0)]);
$me = $stmt->fetch();

if (!$me) {
  logout_user();
  header('Location: login.php?lang=' . urlencode($lang));
  exit;
}

$name  = $me['name'] ?? '';
$email = $me['email'] ?? '';
$phone = $me['phone'] ?? '';
$bio   = $me['bio'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name  = trim($_POST['name'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $bio   = trim($_POST['bio'] ?? '');

  if ($name === '') {
    $errors[] = 'O nome é obrigatório.';
  }

  if (empty($errors)) {
    $stmt = $pdo->prepare("UPDATE users SET name = ?, phone = ?, bio = ? WHERE id = ?");
    $stmt->execute([$name, $phone, $bio, (int)$me['id']]);

    // recarregar dados do utilizador
    $stmt = $pdo->prepare("SELECT id, name, email, phone, bio, created_at FROM users WHERE id = ?");
    $stmt->execute([(int)$me['id']]);
    $me = $stmt->fetch();

    $successMsg = 'Perfil atualizado com sucesso.';
  }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h1 class="h3 mb-1">Perfil</h1>
    <div class="text-white-50 small">Gere os teus dados e preferências.</div>
  </div>
  <a href="purchases.php?lang=<?= htmlspecialchars($lang) ?>" class="btn btn-outline-warning btn-sm">
    <i class="bi bi-receipt me-1"></i> Histórico
  </a>
</div>

<?php if ($successMsg): ?>
  <div class="alert alert-success"><?= htmlspecialchars($successMsg) ?></div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($errors as $e): ?>
        <li><?= htmlspecialchars($e) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="row g-4">
  <div class="col-lg-5">
    <div class="card rounded-4 shadow-sm p-4 h-100">
      <div class="d-flex align-items-center gap-3 mb-3">
        <div class="rounded-circle d-flex align-items-center justify-content-center"
             style="width:54px;height:54px;background:rgba(214,179,106,.15);border:1px solid rgba(214,179,106,.35);">
          <i class="bi bi-person text-warning fs-4"></i>
        </div>
        <div>
          <div class="fw-semibold"><?= htmlspecialchars($me['name'] ?? '') ?></div>
          <div class="text-white-50 small"><?= htmlspecialchars($me['email'] ?? '') ?></div>
        </div>
      </div>

      <div class="small text-white-50">
        <div class="mb-2"><i class="bi bi-calendar3 me-2"></i>
          Conta criada: <?= !empty($me['created_at']) ? date('d/m/Y', strtotime($me['created_at'])) : '—' ?>
        </div>
        <div><i class="bi bi-shield-check me-2"></i>
          Tipo: <?= htmlspecialchars(($user['role'] ?? 'user') === 'admin' ? 'Admin' : 'Utilizador') ?>
        </div>
      </div>

      <hr class="border-secondary border-opacity-25 my-4">

      <a href="logout.php?lang=<?= htmlspecialchars($lang) ?>" class="btn btn-outline-light btn-sm">
        <i class="bi bi-box-arrow-right me-1"></i> Sair
      </a>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card rounded-4 shadow-sm p-4">
      <h2 class="h5 mb-3">Editar dados</h2>

      <form method="post" action="profile.php?lang=<?= htmlspecialchars($lang) ?>">
        <div class="mb-3">
          <label class="form-label">Nome</label>
          <input type="text" name="name" class="form-control"
                 value="<?= htmlspecialchars($name) ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">Telefone</label>
          <input type="text" name="phone" class="form-control"
                 value="<?= htmlspecialchars($phone) ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">Sobre ti</label>
          <textarea name="bio" class="form-control" rows="3"><?= htmlspecialchars($bio) ?></textarea>
        </div>

        <div class="d-flex gap-2">
          <button class="btn btn-warning text-dark" type="submit">
            Guardar alterações
          </button>
          <a class="btn btn-outline-warning" href="change_password.php?lang=<?= htmlspecialchars($lang) ?>">
            Alterar password
          </a>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
