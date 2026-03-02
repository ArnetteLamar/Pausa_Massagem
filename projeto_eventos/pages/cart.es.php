<?php
require_login();

$user = current_user();
$userId = (int)($user['id'] ?? 0);
$lang = $_GET['lang'] ?? 'es';

/* Obtener artículos del carrito (eventos + servicios) */
$stmt = $pdo->prepare("
  SELECT
    c.id AS cart_id,
    c.quantity,

    c.event_id,
    e.title        AS event_title,
    e.event_date   AS event_date,
    e.event_time   AS event_time,
    e.location     AS event_location,
    e.ticket_price AS event_price,

    c.service_id,
    s.name  AS service_name,
    s.price AS service_price

  FROM cart c
  LEFT JOIN events   e ON e.id = c.event_id
  LEFT JOIN services s ON s.id = c.service_id
  WHERE c.user_id = ?
  ORDER BY c.id DESC
");
$stmt->execute([$userId]);
$items = $stmt->fetchAll();

/* Total */
$total = 0.0;
foreach ($items as $it) {
  $price = $it['event_id'] ? (float)$it['event_price'] : (float)$it['service_price'];
  $total += $price * (int)$it['quantity'];
}
?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<h1 class="h3 mb-3">Carrito</h1>

<?php if (!empty($_SESSION['flash_success'])): ?>
  <div class="alert alert-success"><?= htmlspecialchars($_SESSION['flash_success']) ?></div>
  <?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>

<?php if (empty($items)): ?>
  <div class="alert alert-info">Tu carrito está vacío.</div>
  <a href="events.php?lang=<?= htmlspecialchars($lang) ?>" class="btn btn-outline-secondary">Ver eventos</a>
  <a href="massagem.php?lang=<?= htmlspecialchars($lang) ?>" class="btn btn-warning">Ver masajes</a>

<?php else: ?>
  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>Artículo</th>
          <th>Tipo</th>
          <th>Fecha / Info</th>
          <th>Ubicación</th>
          <th class="text-center">Cant.</th>
          <th class="text-end">Precio</th>
          <th class="text-end">Subtotal</th>
          <th></th>
        </tr>
      </thead>

      <tbody>
        <?php foreach ($items as $it): ?>
          <?php
            $isEvent = !empty($it['event_id']);
            $name   = $isEvent ? ($it['event_title'] ?? 'Evento') : ($it['service_name'] ?? 'Servicio');
            $type   = $isEvent ? 'Evento' : 'Masaje';
            $price  = $isEvent ? (float)$it['event_price'] : (float)$it['service_price'];
            $qty    = (int)$it['quantity'];
            $sub    = $price * $qty;

            $dateInfo = $isEvent && !empty($it['event_date'])
              ? date('d/m/Y', strtotime($it['event_date'])) . ' ' . date('H:i', strtotime($it['event_time']))
              : 'Sesión con cita previa';

            $location = $isEvent ? ($it['event_location'] ?? '-') : '-';
          ?>
          <tr>
            <td class="fw-semibold"><?= htmlspecialchars($name) ?></td>
            <td><?= htmlspecialchars($type) ?></td>
            <td><?= htmlspecialchars($dateInfo) ?></td>
            <td><?= htmlspecialchars($location) ?></td>

            <td class="text-center">
              <form action="update_cart_qty.php?lang=<?= htmlspecialchars($lang) ?>" method="post" class="d-inline-flex align-items-center gap-1">
                <input type="hidden" name="cart_id" value="<?= (int)$it['cart_id'] ?>">
                <button class="btn btn-sm btn-outline-light" type="submit" name="action" value="dec">-</button>
                <span class="px-2"><?= $qty ?></span>
                <button class="btn btn-sm btn-outline-light" type="submit" name="action" value="inc">+</button>
              </form>
            </td>

            <td class="text-end"><?= number_format($price, 2, ',', ' ') ?> €</td>
            <td class="text-end"><?= number_format($sub, 2, ',', ' ') ?> €</td>

            <td class="text-end">
              <form action="remove_from_cart.php?lang=<?= htmlspecialchars($lang) ?>" method="post">
                <input type="hidden" name="cart_id" value="<?= (int)$it['cart_id'] ?>">
                <button class="btn btn-sm btn-outline-danger" type="submit">Eliminar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>

      <tfoot>
        <tr>
          <th colspan="6" class="text-end">Total</th>
          <th class="text-end"><?= number_format($total, 2, ',', ' ') ?> €</th>
          <th></th>
        </tr>
      </tfoot>
    </table>
  </div>

  <div class="d-flex flex-wrap gap-2">
    <a href="events.php?lang=<?= htmlspecialchars($lang) ?>" class="btn btn-outline-secondary">Seguir comprando</a>
    <a href="checkout.php?lang=<?= htmlspecialchars($lang) ?>" class="btn btn-warning">Finalizar compra</a>
  </div>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
