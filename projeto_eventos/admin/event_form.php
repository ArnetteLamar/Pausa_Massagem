<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

$errors = [];
$isEdit = false;
$event = [
    'id'           => null,
    'title'        => '',
    'description'  => '',
    'event_date'   => '',
    'event_time'   => '',
    'location'     => '',
    'ticket_price' => '',
];

// se vier com ?id=... → edição
if (isset($_GET['id']) && ctype_digit($_GET['id'])) {
    $isEdit = true;
    $id = (int) $_GET['id'];

    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->execute([$id]);
    $event = $stmt->fetch();

    if (!$event) {
        die('Evento não encontrado.');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id           = $_POST['id'] ?? null;
    $title        = trim($_POST['title'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    $event_date   = $_POST['event_date'] ?? '';
    $event_time   = $_POST['event_time'] ?? '';
    $location     = trim($_POST['location'] ?? '');
    $ticket_price = $_POST['ticket_price'] ?? '';

    // validações simples
    if ($title === '') {
        $errors[] = 'O título é obrigatório.';
    }
    if ($event_date === '') {
        $errors[] = 'A data é obrigatória.';
    }
    if ($event_time === '') {
        $errors[] = 'A hora é obrigatória.';
    }
    if ($location === '') {
        $errors[] = 'O local é obrigatório.';
    }
    if ($ticket_price === '' || !is_numeric($ticket_price)) {
        $errors[] = 'O preço deve ser um número.';
    }

    if (empty($errors)) {
        if ($id) {
            // update
            $stmt = $pdo->prepare("
                UPDATE events
                SET title = ?, description = ?, event_date = ?, event_time = ?, location = ?, ticket_price = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $title,
                $description,
                $event_date,
                $event_time,
                $location,
                $ticket_price,
                $id
            ]);
            header('Location: events_list.php?message=' . urlencode('Evento atualizado com sucesso.'));
            exit;
        } else {
            // insert
            $stmt = $pdo->prepare("
                INSERT INTO events (title, description, event_date, event_time, location, ticket_price)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $title,
                $description,
                $event_date,
                $event_time,
                $location,
                $ticket_price
            ]);
            header('Location: events_list.php?message=' . urlencode('Evento criado com sucesso.'));
            exit;
        }
    } else {
        // voltar a preencher o form com o que foi submetido
        $event = [
            'id'           => $id,
            'title'        => $title,
            'description'  => $description,
            'event_date'   => $event_date,
            'event_time'   => $event_time,
            'location'     => $location,
            'ticket_price' => $ticket_price,
        ];
        $isEdit = (bool) $id;
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title><?= $isEdit ? 'Editar' : 'Novo' ?> evento</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">Admin - Eventos</a>
        <div class="ms-auto d-flex align-items-center gap-2">
            <a href="events_list.php" class="btn btn-outline-light btn-sm">Voltar à lista</a>
            <a href="../logout.php" class="btn btn-outline-light btn-sm">Sair</a>
        </div>
    </div>
</nav>

<div class="container" style="max-width: 700px;">
    <h1 class="mb-4"><?= $isEdit ? 'Editar evento' : 'Novo evento' ?></h1>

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
        <input type="hidden" name="id" value="<?= htmlspecialchars($event['id'] ?? '') ?>">

        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="title" class="form-control"
                   value="<?= htmlspecialchars($event['title'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Descrição</label>
            <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($event['description'] ?? '') ?></textarea>
        </div>

        <div class="row">
            <div class="mb-3 col-md-6">
                <label class="form-label">Data</label>
                <input type="date" name="event_date" class="form-control"
                       value="<?= htmlspecialchars($event['event_date'] ?? '') ?>" required>
            </div>
            <div class="mb-3 col-md-6">
                <label class="form-label">Hora</label>
                <input type="time" name="event_time" class="form-control"
                       value="<?= htmlspecialchars($event['event_time'] ?? '') ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Local</label>
            <input type="text" name="location" class="form-control"
                   value="<?= htmlspecialchars($event['location'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Preço (€)</label>
            <input type="number" step="0.01" name="ticket_price" class="form-control"
                   value="<?= htmlspecialchars($event['ticket_price'] ?? '') ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">
            <?= $isEdit ? 'Guardar alterações' : 'Criar evento' ?>
        </button>
        <a href="events_list.php" class="btn btn-secondary ms-2">Cancelar</a>
    </form>
</div>
</body>
</html>
