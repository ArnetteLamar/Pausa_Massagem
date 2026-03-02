<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

// só admins podem entrar aqui
require_admin();

// estatísticas simples
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalEvents = $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn();
$totalPurchases = $pdo->query("SELECT COUNT(*) FROM purchases")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Painel de Administração</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    

</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <!-- volta à página inicial do site -->
        <a class="navbar-brand" href="../index.php">Eventos</a>

        <div class="ms-auto d-flex align-items-center gap-2">
            <?php if (is_logged_in()): ?>
                <span class="text-light">
                    Olá, <?= htmlspecialchars(current_user()['name']) ?> (Admin)
                </span>
                <!-- logout está fora da pasta /admin -->
                <a href="../logout.php" class="btn btn-outline-light btn-sm">Sair</a>
            <?php else: ?>
                <!-- também fora da pasta /admin -->
                <a href="../login.php" class="btn btn-outline-light btn-sm">Login</a>
                <a href="../register.php" class="btn btn-primary btn-sm">Registar</a>
            <?php endif; ?>
        </div>
    </div>
</nav>


<div class="container">
    <h1 class="mb-4">Painel de Administração</h1>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-primary">
                <div class="card-body">
                    <h5 class="card-title">Utilizadores</h5>
                    <p class="card-text display-6"><?= $totalUsers ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-success">
                <div class="card-body">
                    <h5 class="card-title">Eventos</h5>
                    <p class="card-text display-6"><?= $totalEvents ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-warning">
                <div class="card-body">
                    <h5 class="card-title">Compras</h5>
                    <p class="card-text display-6"><?= $totalPurchases ?></p>
                </div>
            </div>
        </div>
    </div>

    <h2 class="mb-3">Gestão</h2>
    <div class="list-group">
        <a href="events_list.php" class="list-group-item list-group-item-action">
            Gerir eventos
        </a>
        <a href="users_list.php" class="list-group-item list-group-item-action">
            Gerir utilizadores
        </a>
        <a href="purchases_list.php" class="list-group-item list-group-item-action">
            Ver compras
        </a>
    </div>
</div>
</body>
</html>
