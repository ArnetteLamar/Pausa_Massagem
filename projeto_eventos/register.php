<?php 
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/auth.php";



$errors = [];
$success = null;

$name  = '';
$email = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $name  = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $confirm  = $_POST['confirm_password'] ?? '';

  if ($password !== $confirm) {
    $errors[] = "As passwords não coincidem.";
  }

  if (!$errors) {
    try {
      $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

      $hash = password_hash($password, PASSWORD_DEFAULT);

      $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
      $stmt->execute([$name, $email, $hash]);

      $success = "Conta criada com sucesso! ✅";

      // limpa campos depois de sucesso
      $name = '';
      $email = '';

    } catch (PDOException $e) {
      // exemplo comum: email duplicado
      if (str_contains($e->getMessage(), 'Duplicate')) {
        $errors[] = "Esse email já está registado.";
      } else {
        $errors[] = "Erro BD: " . $e->getMessage();
      }
    }
  }
}

include __DIR__ . "/includes/header.php";
?>

<div class="login-page">
  <div class="login-card">

    <div class="text-center mb-3">
      <img src="assets/img/logo/logoo.png" alt="Logo" height="55">
    </div>

    <h1 class="h4 mb-4 text-center text-white">Criar conta</h1>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post">
      <div class="mb-3">
        <label class="form-label text-white-50">Name:</label>
        <input type="text" name="name" class="form-control"
               value="<?= htmlspecialchars($name) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label text-white-50">Email:</label>
        <input type="email" name="email" class="form-control"
               value="<?= htmlspecialchars($email) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label text-white-50">Password</label>
        <div class="input-group">
          <input type="password" name="password" id="password" class="form-control" required>
          <button type="button"
                  class="btn btn-outline-secondary toggle-password"
                  data-target="password">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label text-white-50">Confirm password</label>
        <div class="input-group">
          <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
          <button type="button"
                  class="btn btn-outline-secondary toggle-password"
                  data-target="confirm_password">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn btn-warning text-dark w-100">Registar</button>

      <p class="mt-3 mb-0 text-center text-white-50">
        Já tens conta? <a class="text-warning text-decoration-none" href="login.php">Entrar</a>
      </p>
    </form>

  </div>
</div>

<?php if ($success): ?>
  <!-- Toast (sucesso) -->
  <div class="toast-container position-fixed bottom-0 end-0 p-4">
    <div id="registerToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body">
          <?= htmlspecialchars($success) ?>
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  </div>

  <script>
document.addEventListener("DOMContentLoaded", function(){
  const toastEl = document.getElementById('registerToast');

  if(toastEl){
    const toast = new bootstrap.Toast(toastEl, { delay: 2000 });
    toast.show();

    // redireciona depois de mostrar o aviso
    setTimeout(() => {
      window.location.href = "login.php";
    }, 2200);
  }
});
</script>

<?php endif; ?>

<script>
document.addEventListener('click', function (e) {
  const btn = e.target.closest('.toggle-password');
  if (!btn) return;

  const inputId = btn.getAttribute('data-target');
  const input = document.getElementById(inputId);
  if (!input) return;

  const icon = btn.querySelector('i');

  if (input.type === 'password') {
    input.type = 'text';
    if (icon) {
      icon.classList.remove('bi-eye');
      icon.classList.add('bi-eye-slash');
    }
  } else {
    input.type = 'password';
    if (icon) {
      icon.classList.remove('bi-eye-slash');
      icon.classList.add('bi-eye');
    }
  }
});
</script>

<?php include __DIR__ . "/includes/footer.php"; ?>
