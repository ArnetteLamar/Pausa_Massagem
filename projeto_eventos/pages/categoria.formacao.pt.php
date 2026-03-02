<section class="mb-4 rounded-4 overflow-hidden"
         style="background:url('<?= htmlspecialchars($cat['hero_img']) ?>') center/cover; min-height: 360px;">
  <div style="background: rgba(0,0,0,.55); min-height:360px;" class="d-flex align-items-center">
    <div class="container py-5">
      <h1 class="display-6 fw-semibold text-white mb-2"><?= htmlspecialchars($cat['title']) ?></h1>
      <p class="text-white-50 col-lg-7 mb-4"><?= htmlspecialchars($cat['desc']) ?></p>

      <div class="d-flex gap-2 flex-wrap">
        <a href="#eventos" class="btn btn-warning">Ver datas</a>
        <a href="contact.php" class="btn btn-outline-light">Falar connosco</a>
      </div>
    </div>
  </div>
</section>

<section class="mb-5">
  <h2 class="h4 mb-3">O que vais aprender</h2>

  <div class="row g-4">
    <?php foreach ($cat['gallery'] as $img): ?>
      <div class="col-md-4">
        <div class="card rounded-4 shadow-sm h-100 overflow-hidden">
          <img src="<?= htmlspecialchars($img) ?>" class="w-100 category-title-img" alt="<?= htmlspecialchars($cat['title']) ?>">
          <div class="card-body">
            <p class="text-white-50 small mb-0">
              Fundamentos essenciais, prática orientada e consciência corporal — para começares com segurança.
            </p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="mb-5">
  <div class="row g-3">
    <?php foreach ($cat['bullets'] as $b): ?>
      <div class="col-md-4">
        <div class="p-4 rounded-4 bg-black border border-secondary border-opacity-25 h-100">
          <div class="fw-semibold text-white">
            <i class="bi bi-check2 text-warning me-2"></i><?= htmlspecialchars($b) ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section id="eventos" class="mb-5">
  <div class="d-flex justify-content-between align-items-end mb-3">
    <h2 class="h4 mb-0">Próximos eventos</h2>
    <a href="events.php" class="text-decoration-none">Ver todos →</a>
  </div>

  <?php if (empty($events)): ?>
    <div class="alert alert-info">Ainda não existem datas disponíveis para esta categoria.</div>
  <?php else: ?>
    <div class="row">
      <?php foreach ($events as $event): ?>
        <div class="col-md-6 col-lg-3 mb-4">
          <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="card-body d-flex flex-column">
              <h3 class="h6 fw-semibold mb-2"><?= htmlspecialchars($event['title']) ?></h3>
              <div class="text-muted small mb-2">
                <?= date('d/m/Y', strtotime($event['event_date'])) ?> • <?= date('H:i', strtotime($event['event_time'])) ?>
              </div>
              <div class="text-muted small mb-3">
                <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($event['location']) ?>
              </div>

              <div class="mt-auto d-flex justify-content-between align-items-center">
                <span class="badge bg-warning text-dark">
                  <?= number_format((float)$event['ticket_price'], 2, ',', ' ') ?> €
                </span>
                <a href="event_details.php?id=<?= (int)$event['id'] ?>" class="btn btn-outline-light btn-sm">
                  Detalhes
                </a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
