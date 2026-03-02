<?php

require_once __DIR__ . '/includes/auth.php'; 
require_once __DIR__ . '/includes/db.php';


$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'Preenche o email e a password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            login_user($user);
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Credenciais inválidas.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Login - Eventos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>

<div class="login-page">
  <div class="login-card">
    
    <div class="text-center mb-3">
      <img src="assets/img/logo/logoo.png" alt="Logo" height="35">
    </div>

    <h1 class="h4 mb-4 text-center text-white">Entrar</h1>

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
        <label class="form-label text-white-50">Email</label>
        <input type="email" name="email" class="form-control"
               value="<?= htmlspecialchars($email) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label text-white-50">Password</label>
        <div class="input-group">
          <input type="password" name="password" id="login_password" class="form-control" required>
          <button type="button" class="btn btn-outline-secondary toggle-password" data-target="login_password">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn btn-warning text-dark w-100">Entrar</button>
                <span class="btn-separator"></span>
      <p class="mt-3 mb-0 text-center text-white-50">
        Ainda não tens conta? <a class="text-warning text-decoration-none" href="register.php">Registar</a>
      </p>
    </form>

  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>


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

</body>
</html>
