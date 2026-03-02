<!-- HERO MASSAGES -->
<section class="mb-4">
  <div class="p-4 p-md-5 rounded-4 bg-black border border-secondary border-opacity-25">
    <h1 class="h3 mb-2">Massages</h1>
    <p class="text-white-50 mb-0">
      Rituals designed to care for the body, calm the mind, and restore energy.
    </p>
  </div>
</section>

<!-- INTRO -->
<section class="mb-5">
  <div class="card rounded-4 shadow-sm p-4">
    <p class="text-white-50 mb-0">
      Massages are performed with presence, listening, and intention.
      Each session is adapted to the individual, respecting the body’s rhythm and the moment of the person receiving it.
      Through therapeutic techniques and our own rituals, we create a safe space for pause and reconnection.
    </p>
  </div>
</section>

<!-- AMBIENCE PHOTO -->
<section class="mb-5">
  <div class="rounded-4 overflow-hidden shadow-sm">
    <img src="assets/img/massagem/massagem4.jpg"
         alt="Massage environment"
         class="w-100"
         style="max-height:420px; object-fit:cover;">
  </div>
</section>


<!-- RITUALS -->
<section class="mb-5">
  <h2 class="h4 mb-3">Massage Rituals</h2>
  

  <div class="row g-4">
    <div class="col-md-6">
      <div class="card rounded-4 shadow-sm p-4 h-100">
        <h3 class="h5 mb-2 text-warning">Tree Ritual</h3>
        <img src="assets/img/massagem/arvore.png"
                class="w-100 rounded-4 mb-3"
                style="height:180px; object-fit:cover;"
                alt="Tree Ritual">

        <p class="text-white-50 mb-0">
          Localized massage on specific areas of the body. Ideal for relieving tension, bringing emotional balance, and promoting a deep sense of safety and presence.
        </p>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card rounded-4 shadow-sm p-4 h-100">
        <h3 class="h5 mb-2 text-warning">Forest Ritual</h3>
        <img src="assets/img/massagem/floresta.png"
            class="w-100 rounded-4 mb-3"
            style="height:180px; object-fit:cover;"
            alt="Forest Ritual">

        <p class="text-white-50 mb-0">
          Full-body massage with continuous movements. Promotes deep relaxation, emotional release, and the renewal of vital energy.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- WHAT'S INCLUDED -->
<section class="mb-5">
  <div class="card rounded-4 shadow-sm p-4">
    <h2 class="h4 mb-3">What the session may include</h2>

    <div class="row g-3">
      <div class="col-md-6">
        <ul class="list-unstyled mb-0">
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Back massage to relieve tension</li>
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Arm massage to release muscle fatigue</li>
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Leg massage to improve circulation</li>
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Hand and foot reflexology</li>
        </ul>
      </div>

      <div class="col-md-6">
        <ul class="list-unstyled mb-0">
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Neck and shoulder stretching</li>
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Craniofacial massage</li>
          <li class="mb-2"><i class="bi bi-check2 text-warning me-2"></i>Aromatherapy with essential oils</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- GALLERY -->
<section class="mb-5">
  <div class="row g-4">
    <div class="col-md-6">
      <div class="rounded-4 overflow-hidden shadow-sm h-100">
        <img src="assets/img/massagem/massagem1.jpg"
             alt="Relaxing massage"
             class="w-100 h-100"
             style="object-fit:cover;">
      </div>
    </div>

    <div class="col-md-6">
      <div class="rounded-4 overflow-hidden shadow-sm h-100">
        <img src="assets/img/massagem/massagem5.jpg"
             alt="Massage detail"
             class="w-100 h-100"
             style="object-fit:cover;">
      </div>
    </div>
  </div>
</section>


<!-- PRICES -->
<section class="mb-5">
  <h2 class="h4 mb-3">Prices:</h2>

  <div class="row g-4">

    <!-- 60 min -->
    <div class="col-12 col-md-4">
      <div class="card rounded-4 shadow-sm p-4 text-center h-100 d-flex flex-column">
        <h3 class="h6 mb-2">60-Minute Session</h3>
        <div class="price-badge mb-3">60 €</div>
        <p class="text-white-50 small mb-3">
          Ideal for relaxation and relief of localized tension.
        </p>

        <form action="add_service_to_cart.php?lang=<?= htmlspecialchars($_GET['lang'] ?? 'en') ?>" method="post" class="mt-auto">
          <input type="hidden" name="service_id" value="1">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="btn btn-warning w-100">
            <i class="bi bi-cart-plus me-1"></i> Add to cart
          </button>
        </form>
      </div>
    </div>

    <!-- 90 min -->
    <div class="col-12 col-md-4">
      <div class="card rounded-4 shadow-sm p-4 text-center h-100 d-flex flex-column">
        <h3 class="h6 mb-2">90-Minute Session</h3>
        <div class="price-badge mb-3">85 €</div>
        <p class="text-white-50 small mb-3">
          Complete session for deep and lasting relaxation.
        </p>

        <form action="add_service_to_cart.php?lang=<?= htmlspecialchars($_GET['lang'] ?? 'en') ?>" method="post" class="mt-auto">
          <input type="hidden" name="service_id" value="2">
          <input type="hidden" name="quantity" value="1">
          <button type="submit" class="btn btn-warning w-100">
            <i class="bi bi-cart-plus me-1"></i> Add to cart
          </button>
        </form>
      </div>
    </div>





    <div class="col-12 col-md-4">
      <div class="card rounded-4 shadow-sm p-4 text-center h-100 d-flex flex-column">
        <h3 class="h6 mb-2">Couples session</h3>
        <div class="price-badge mb-3">Upon request</div>
        <p class="text-white-50 small mb-3">
          A shared experience, ideal for couples or friends.
        </p>

        <a href="contact.php" class="btn btn-outline-light w-100 mt-auto">
          Request information
        </a>
      </div>
    </div>
  </div>
</section>

