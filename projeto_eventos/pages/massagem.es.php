<!-- HERO MASAJES -->
<section class="mb-4">
  <div class="p-4 p-md-5 rounded-4 bg-black border border-secondary border-opacity-25">
    <h1 class="h3 mb-2">Masajes</h1>
    <p class="text-white-50 mb-0">
      Rituales pensados para cuidar el cuerpo, calmar la mente y restaurar la energía.
    </p>
  </div>
</section>

<!-- INTRO -->
<section class="mb-5">
  <div class="card rounded-4 shadow-sm p-4">
    <p class="text-white-50 mb-0">
      Los masajes se realizan con presencia, escucha e intención.
      Cada sesión se adapta a la persona, respetando el ritmo del cuerpo y el momento de quien recibe.
      A través de técnicas terapéuticas y rituales propios, creamos un espacio seguro de pausa y reconexión.
    </p>
  </div>
</section>

<!-- FOTO AMBIENTE -->
<section class="mb-5">
  <div class="rounded-4 overflow-hidden shadow-sm">
    <img src="assets/img/massagem/massagem4.jpg"
         alt="Ambiente de masaje"
         class="w-100"
         style="max-height:420px; object-fit:cover;">
  </div>
</section>


<!-- RITUALES -->
<section class="mb-5">
  <h2 class="h4 mb-3">Rituales de Masaje</h2>
  

  <div class="row g-4">
    <div class="col-md-6">
      <div class="card rounded-4 shadow-sm p-4 h-100">
        <h3 class="h5 mb-2 text-warning">Ritual Árbol</h3>
        <img src="assets/img/massagem/arvore.png"
                class="w-100 rounded-4 mb-3"
                style="height:180px; object-fit:cover;"
                alt="Ritual Árbol">

        <p class="text-white-50 mb-0">
         Masaje localizado en áreas específicas del cuerpo. Ideal para aliviar tensiones, aportar equilibrio emocional y promover una profunda sensación de seguridad y presencia.
        </p>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card rounded-4 shadow-sm p-4 h-100">
        <h3 class="h5 mb-2 text-warning">Ritual Bosque</h3>
        <img src="assets/img/massagem/floresta.png"
            class="w-100 rounded-4 mb-3"
            style="height:180px; object-fit:cover;"
            alt="Ritual Bosque">

        <p class="text-white-50 mb-0">
          Masaje de cuerpo completo con movimientos continuos. Favorece la relajación profunda, la liberación emocional y la renovación de la energía vital.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- QUÉ INCLUYE -->
<section class="mb-5">
  <div class="card rounded-4 shadow-sm p-4">
    <h2 class="h4 mb-3">Qué puede incluir la sesión</h2>

    <div class="row g-3">
      <div class="col-md-6">
        <ul class="list-unstyled mb-0">
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Masaje de espalda para aliviar tensiones</li>
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Masaje en los brazos para liberar la fatiga muscular</li>
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Masaje en las piernas para mejorar la circulación</li>
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Reflexología en manos y pies</li>
        </ul>
      </div>

      <div class="col-md-6">
        <ul class="list-unstyled mb-0">
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Estiramientos cervicales y de hombros</li>
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Masaje craneofacial</li>
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Aromaterapia con aceites esenciales</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- GALERÍA -->
<section class="mb-5">
  <div class="row g-4">
    <div class="col-md-6">
      <div class="rounded-4 overflow-hidden shadow-sm h-100">
        <img src="assets/img/massagem/massagem1.jpg"
             alt="Masaje relajante"
             class="w-100 h-100"
             style="object-fit:cover;">
      </div>
    </div>

    <div class="col-md-6">
      <div class="rounded-4 overflow-hidden shadow-sm h-100">
        <img src="assets/img/massagem/massagem5.jpg"
             alt="Detalle de masaje"
             class="w-100 h-100"
             style="object-fit:cover;">
      </div>
    </div>
  </div>
</section>


<!-- PRECIOS -->
<section class="mb-5">
  <h2 class="h4 mb-3">Precios:</h2>

  <div class="row g-4">

    <!-- 60 min -->
    <div class="col-12 col-md-4">
      <div class="card rounded-4 shadow-sm p-4 text-center h-100 d-flex flex-column">
        <h3 class="h6 mb-2">Sesión de 60 minutos</h3>
        <div class="price-badge mb-3">60 €</div>
        <p class="text-white-50 small mb-3">
          Ideal para relajación y alivio de tensiones localizadas.
        </p>

        <form action="add_service_to_cart.php?lang=<?= htmlspecialchars($_GET['lang'] ?? 'es') ?>" method="post" class="mt-auto">
          <input type="hidden" name="service_id" value="1">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="btn btn-warning w-100">
            <i class="bi bi-cart-plus me-1"></i> Añadir al carrito
          </button>
        </form>
      </div>
    </div>

    <!-- 90 min -->
    <div class="col-12 col-md-4">
      <div class="card rounded-4 shadow-sm p-4 text-center h-100 d-flex flex-column">
        <h3 class="h6 mb-2">Sesión de 90 minutos</h3>
        <div class="price-badge mb-3">85 €</div>
        <p class="text-white-50 small mb-3">
          Sesión completa para una relajación profunda y duradera.
        </p>

        <form action="add_service_to_cart.php?lang=<?= htmlspecialchars($_GET['lang'] ?? 'es') ?>" method="post" class="mt-auto">
          <input type="hidden" name="service_id" value="2">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="btn btn-warning w-100">
            <i class="bi bi-cart-plus me-1"></i> Añadir al carrito
          </button>
        </form>
      </div>
    </div>



    <div class="col-12 col-md-4">
      <div class="card rounded-4 shadow-sm p-4 text-center h-100 d-flex flex-column">
        <h3 class="h6 mb-2">Sesión para dos</h3>
        <div class="price-badge mb-3">Bajo consulta</div>
        <p class="text-white-50 small mb-3">
          Experiencia compartida, ideal para parejas o amigos.
        </p>

        <a href="contact.php" class="btn btn-outline-light w-100 mt-auto">
          Solicitar información
        </a>
      </div>
    </div>
  </div>
</section>


<!-- CTA -->
<section class="mb-4">
  <div class="p-4 rounded-4 bg-black border border-secondary border-opacity-25 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h2 class="h5 mb-1">¿Quieres reservar un masaje?</h2>
      <p class="text-white-50 mb-0">
        Las sesiones se realizan con cita previa.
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
