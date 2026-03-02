<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

// mensagem opcional depois de criar/editar/apagar
$message = $_GET['message'] ?? '';

// buscar eventos
$stmt = $pdo->query("SELECT * FROM events ORDER BY event_date DESC, event_time DESC");
$events = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Gerir eventos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Admin - Eventos</a>
        <div class="ms-auto d-flex align-items-center gap-2">
            <a href="../index.php" class="btn btn-outline-light btn-sm">Ver site</a>
            <a href="../logout.php" class="btn btn-outline-light btn-sm">Sair</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Eventos</h1>
        <a href="event_form.php" class="btn btn-primary">+ Novo evento</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($events)): ?>
        <div class="alert alert-info">
            Ainda não existem eventos.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Data</th>
                    <th>Local</th>
                    <th>Preço (€)</th>
                    <th style="width: 150px;">Ações</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($events as $event): ?>
                    <tr>
                        <td><?= $event['id'] ?></td>
                        <td><?= htmlspecialchars($event['title']) ?></td>
                        <td>
                            <?= date('d/m/Y', strtotime($event['event_date'])) ?>
                            <?= date('H:i', strtotime($event['event_time'])) ?>
                        </td>
                        <td><?= htmlspecialchars($event['location']) ?></td>
                        <td><?= number_format($event['ticket_price'], 2, ',', ' ') ?></td>
                        <td>
                            <a href="event_form.php?id=<?= $event['id'] ?>" class="btn btn-sm btn-outline-primary">
                                Editar
                            </a>
                            <a href="delete_event.php?id=<?= $event['id'] ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Tem a certeza que pretende apagar este evento?');">
                                Apagar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
