<div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h3 mb-0">Eventos</h1>
    <div class="text-muted small">Organizados por tema para uma navegação mais rápida.</div>
  </div>
  <a href="index.php" class="btn btn-outline-secondary btn-sm mt-2 mt-md-0">Voltar ao início</a>
</div>

<form class="card card-body shadow-sm mb-4 premium-filters" method="get" action="events.php">
  <input type="hidden" name="lang" value="<?= htmlspecialchars($lang) ?>">

  <div class="row g-3 align-items-end">
    <div class="col-md-6">
      <label class="form-label" for="q">Pesquisar</label>
      <input type="text" class="form-control" id="q" name="q"
             placeholder="Ex: massagem, relaxamento, Lisboa..."
             value="<?= htmlspecialchars($q) ?>">
    </div>

    <div class="col-md-3">
      <label class="form-label" for="date">Data</label>
      <input type="date" class="form-control" id="date" name="date"
             value="<?= htmlspecialchars($date) ?>">
    </div>

    <div class="col-md-3">
      <label class="form-label" for="category">Categoria</label>
      <select class="form-select" id="category" name="category">
        <?php foreach ($categories as $value => $ignore): ?>
          <option value="<?= htmlspecialchars($value) ?>" <?= $category === $value ? 'selected' : '' ?>>
            <?= htmlspecialchars(label_for($value, $labels, $lang)) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-12 d-flex gap-2">
      <button type="submit" class="btn btn-warning btn-sm">Aplicar filtros</button>
      <a href="events.php?lang=<?= htmlspecialchars($lang) ?>" class="btn btn-outline-secondary btn-sm">Limpar</a>
    </div>
  </div>
</form>

<?php if (empty($groupedEvents)): ?>
  <div class="alert alert-info">Não foram encontrados eventos com esses filtros.</div>
<?php else: ?>

  <?php foreach ($groupedEvents as $cat => $items): ?>
    <section class="premium-group mb-5">

      <!-- CABEÇALHO DO GRUPO -->
      <div class="premium-group-header">
        <div>
          <h2 class="h5 mb-1"><?= htmlspecialchars(label_for($cat, $labels, $lang)) ?></h2>
          <div class="text-muted small"><?= count($items) ?> sessão(ões) disponíveis</div>
        </div>

        <span class="badge premium-badge">
          <?= htmlspecialchars(label_for($cat, $labels, $lang)) ?>
        </span>
      </div>

      <!-- CAIXA INTERIOR COM DIVISÓRIAS -->
      <div class="premium-group-body">
        <?php foreach ($items as $i => $event): ?>
          <div class="premium-event-row <?= $i > 0 ? 'with-divider' : '' ?>">

            <div class="premium-date">
              <div class="premium-day"><?= date('d', strtotime($event['event_date'])) ?></div>
              <div class="premium-month"><?= date('M', strtotime($event['event_date'])) ?></div>
            </div>

            <div class="premium-main">
              <div class="premium-title">
                <?= htmlspecialchars(tr_field($event, 'title', $lang)) ?>
              </div>

              <div class="premium-meta">
                <span><?= htmlspecialchars(fmt_date($event['event_date'], $lang)) ?></span>
                <span class="dot">•</span>
                <span>
                  <?= ($lang === 'es') ? 'a las' : (($lang === 'en') ? 'at' : 'às') ?>
                  <?= htmlspecialchars(fmt_time($event['event_time'])) ?>
                </span>
                <span class="dot">•</span>
                <span><?= htmlspecialchars(tr_field($event, 'location', $lang)) ?></span>
              </div>
            </div>

            <div class="premium-action">
              <a href="event_details.php?id=<?= (int)$event['id'] ?>" class="btn btn-outline-warning btn-sm">
                Detalhes
              </a>
            </div>

          </div>
        <?php endforeach; ?>
      </div>

    </section>
  <?php endforeach; ?>

<?php endif; ?>
