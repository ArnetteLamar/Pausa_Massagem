<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="events.php" class="btn btn-outline-secondary btn-sm">← Back to events</a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
      <div>
        <h1 class="h3 mb-2">
          <?= htmlspecialchars(tr_field($event, 'title', $_SESSION['lang'] ?? 'en')) ?>
        </h1>

        <span class="badge badge-cat">
          <?= htmlspecialchars($event['category'] ?? '') ?>
        </span>
      </div>

      <div class="text-end">
        <span class="badge bg-warning text-dark fs-6">
          <?= number_format((float)$event['ticket_price'], 2, ',', ' ') ?> €
        </span>
      </div>
    </div>

    <hr>

    <p class="mb-2">
      <strong>Date:</strong>
      <?= date('d/m/Y', strtotime($event['event_date'])) ?> at <?= date('H:i', strtotime($event['event_time'])) ?>
    </p>

    <p class="mb-3">
      <strong>Location:</strong>
      <?= htmlspecialchars(tr_field($event, 'location', $_SESSION['lang'] ?? 'en')) ?>
    </p>

    <h2 class="h5">Description</h2>
    <p class="text-muted">
      <?= nl2br(htmlspecialchars(tr_field($event, 'description', $_SESSION['lang'] ?? 'en') ?: 'No description.')) ?>
    </p>

    <hr>

    <form action="add_to_cart.php" method="post" class="d-flex flex-wrap gap-2">
      <input type="hidden" name="event_id" value="<?= (int)$event['id'] ?>">

      <div style="max-width: 140px;">
        <label class="form-label" for="quantity">Quantity</label>
        <input type="number" class="form-control" id="quantity" name="quantity"
               value="1" min="1" max="20" required>
      </div>

      <button type="submit" class="btn btn-warning text-dark align-self-end">
        Add to cart
      </button>

      <a href="cart.php" class="btn btn-outline-warning align-self-end">
        View cart
      </a>
    </form>
  </div>
</div>
