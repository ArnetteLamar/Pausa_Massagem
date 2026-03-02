<!-- HERO MASSAGENS -->
<section class="mb-4">
  <div class="p-4 p-md-5 rounded-4 bg-black border border-secondary border-opacity-25">
    <h1 class="h3 mb-2">Massagens</h1>
    <p class="text-white-50 mb-0">
      Rituais pensados para cuidar do corpo, acalmar a mente e restaurar a energia.
    </p>
  </div>
</section>

<!-- INTRO -->
<section class="mb-5">
  <div class="card rounded-4 shadow-sm p-4">
    <p class="text-white-50 mb-0">
      As massagens são realizadas com presença, escuta e intenção.
      Cada sessão é adaptada à pessoa, respeitando o ritmo do corpo e o momento de quem recebe
      Através de técnicas terapêuticas e rituais próprios, criamos um espaço seguro de pausa e reconexão
    </p>
  </div>
</section>

<!-- FOTO AMBIENTE -->
<section class="mb-5">
  <div class="rounded-4 overflow-hidden shadow-sm">
    <img src="assets/img/massagem/massagem4.jpg"
         alt="Ambiente de massagem"
         class="w-100"
         style="max-height:420px; object-fit:cover;">
  </div>
</section>


<!-- RITUAIS -->
<section class="mb-5">
  <h2 class="h4 mb-3">Rituais de Massagem</h2>
  

  <div class="row g-4">
    <div class="col-md-6">
      <div class="card rounded-4 shadow-sm p-4 h-100">
        <h3 class="h5 mb-2 text-warning">Ritual Árvore</h3>
        <img src="assets/img/massagem/arvore.png"
                class="w-100 rounded-4 mb-3"
                style="height:180px; object-fit:cover;"
                alt="Ritual Árvore">

        <p class="text-white-50 mb-0">
          Massagem Localizada em certass partes do corpo. Ideal para aliviar tensões,
          trazer estabilidade emocional e promover uma sensação profunda de segurança e presença.
        </p>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card rounded-4 shadow-sm p-4 h-100">
        <h3 class="h5 mb-2 text-warning">Ritual Floresta</h3>
        <img src="assets/img/massagem/floresta.png"
            class="w-100 rounded-4 mb-3"
            style="height:180px; object-fit:cover;"
            alt="Ritual Árvore">

        <p class="text-white-50 mb-0">
          Massagem Corpo todo, com movimentos contínuos.
          Favorece o relaxamento profundo, a libertação emocional e a renovação da energia vital.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- O QUE INCLUI -->
<section class="mb-5">
  <div class="card rounded-4 shadow-sm p-4">
    <h2 class="h4 mb-3">O que pode incluir a sessão</h2>

    <div class="row g-3">
      <div class="col-md-6">
        <ul class="list-unstyled mb-0">
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Massagem nas costas para aliviar tensões</li>
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Massagem nos braços para libertar fadiga muscular</li>
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Massagem nas pernas para melhorar a circulação</li>
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Reflexologia em mãos e pés</li>
        </ul>
      </div>

      <div class="col-md-6">
        <ul class="list-unstyled mb-0">
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Alongamento de cervicais e ombros</li>
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Massagem craniofacial</li>
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Aromaterapia com óleos essenciais</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- GALERIA -->
<section class="mb-5">
  <div class="row g-4">
    <div class="col-md-6">
      <div class="rounded-4 overflow-hidden shadow-sm h-100">
        <img src="assets/img/massagem/massagem1.jpg"
             alt="Massagem relaxante"
             class="w-100 h-100"
             style="object-fit:cover;">
      </div>
    </div>

    <div class="col-md-6">
      <div class="rounded-4 overflow-hidden shadow-sm h-100">
        <img src="assets/img/massagem/massagem5.jpg"
             alt="Detalhe de massagem"
             class="w-100 h-100"
             style="object-fit:cover;">
      </div>
    </div>
  </div>
</section>




<!-- PREÇOS -->
<section class="mb-5">
  <h2 class="h4 mb-3">Preços:</h2>

  <div class="row g-4">

    <!-- 60 min -->
    <div class="col-12 col-md-4">
      <div class="card rounded-4 shadow-sm p-4 text-center h-100 d-flex flex-column">
        <h3 class="h6 mb-2">Sessão 60 minutos</h3>
        <div class="price-badge mb-3">60 €</div>
        <p class="text-white-50 small mb-3">
          Ideal para relaxamento e alívio de tensões localizadas.
        </p>

        <form action="add_service_to_cart.php?lang=<?= htmlspecialchars($_GET['lang'] ?? 'pt') ?>"  method="post" class="mt-auto">
        <input type="hidden" name="service_id" value="1">
        <input type="hidden" name="quantity" value="1">
        <button type="submit" class="btn btn-warning w-100">
          <i class="bi bi-cart-plus me-1"></i> Adicionar ao carrinho
        </button>
      </form>

      </div>
    </div>

    <!-- 90 min -->
    <div class="col-12 col-md-4">
      <div class="card rounded-4 shadow-sm p-4 text-center h-100 d-flex flex-column">
        <h3 class="h6 mb-2">Sessão 90 minutos</h3>
        <div class="price-badge mb-3">85 €</div>
        <p class="text-white-50 small mb-3">
          Sessão completa para um relaxamento profundo e duradouro.
        </p>

        <form action="add_service_to_cart.php?lang=<?= htmlspecialchars($_GET['lang'] ?? 'pt') ?>"  method="post" class="mt-auto">
          <input type="hidden" name="service_id" value="2">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="btn btn-warning w-100">
            <i class="bi bi-cart-plus me-1"></i> Adicionar ao carrinho
          </button>
        </form>

      </div>
    </div>

    <!-- Sessão a dois -->
    <div class="col-12 col-md-4">
      <div class="card rounded-4 shadow-sm p-4 text-center h-100 d-flex flex-column">
        <h3 class="h6 mb-2">Sessão a dois</h3>
        <div class="price-badge mb-3">Sob consulta</div>
        <p class="text-white-50 small mb-3">
          Experiência partilhada, ideal para casais ou amigos.
        </p>

        <a href="contact.php" class="btn btn-outline-light w-100 mt-auto">
          Pedir informações
        </a>
      </div>
    </div>

  </div>
</section>



<!-- CTA -->
<section class="mb-4">
  <div class="p-4 rounded-4 bg-black border border-secondary border-opacity-25 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h2 class="h5 mb-1">Queres marcar uma massagem?</h2>
      <p class="text-white-50 mb-0">
        As sessões são realizadas por marcação prévia.
      </p>
    </div>
    <div class="d-flex gap-2">
      <a href="https://wa.me/351922274522" target="_blank" class="btn btn-warning">
        <i class="bi bi-whatsapp me-1"></i> WhatsApp
      </a>
      <a href="contact.php" class="btn btn-outline-light">
        Contacto
      </a>
    </div>
  </div>
</section>