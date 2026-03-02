<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/i18n.php';

require_login();

require_once __DIR__ . '/services/CartService.php';
require_once __DIR__ . '/services/PaymentService.php';
require_once __DIR__ . '/services/NotificationService.php';

$config = require __DIR__ . '/config/payments.php';

$user = current_user();
$userId = (int)($user['id'] ?? 0);

// ✅ criar serviços (faltava no teu snippet)
$cartService    = new CartService($pdo);
$paymentService = new PaymentService($pdo, $config);
$notifyService  = new NotificationService($pdo);

// ✅ buscar itens já normalizados (eventos + serviços)
$items = $cartService->getItems($userId);
if (!$items) {
  header('Location: cart.php');
  exit;
}

// ✅ total consistente (eventos + serviços)
$total = $cartService->calcTotal($items);

$errors = [];
$success = null;

$successRef = null;
$successMethod = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $method = $_POST['method'] ?? '';

  if (!in_array($method, ['mbway', 'paypal', 'transferencia'], true)) {
    $errors[] = "Método de pagamento inválido.";
  }

  // Upload comprovativo (opcional)
  $proofPath = null;

  try {
    if (!$errors && !empty($_FILES['proof']['name'])) {
      $dir = __DIR__ . "/uploads/proofs";
      if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
      }

      $ext = strtolower(pathinfo($_FILES['proof']['name'], PATHINFO_EXTENSION));
      $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
      if (!in_array($ext, $allowed, true)) {
        throw new Exception("Formato inválido. Usa JPG, PNG ou PDF.");
      }

      $fileName = "proof_" . time() . "_" . bin2hex(random_bytes(6)) . "." . $ext;
      $dest = $dir . "/" . $fileName;

      if (!move_uploaded_file($_FILES['proof']['tmp_name'], $dest)) {
        throw new Exception("Não foi possível guardar o comprovativo.");
      }

      $proofPath = "uploads/proofs/" . $fileName;
    }

    if (!$errors) {
      // ✅ validar telemóvel só se for mbway
      if ($method === 'mbway') {
        $paymentService->normalizePtPhone($_POST['mbway_phone'] ?? '');
      }

      // 1) Criar compra + itens + pagamento
      $order = $paymentService->createPendingOrder($userId, $items, $method, $proofPath);

      $successRef = $order['reference'];
      $successMethod = $order['method'];

      // ✅ Preparar MB WAY (mock) — fica pronto para API real depois
      if ($successMethod === 'mbway') {
        $phone = $paymentService->normalizePtPhone($_POST['mbway_phone'] ?? '');
        $paymentService->requestMbWay($phone, (float)$order['total'], $successRef);
      }

      // 2) Notificar admin
      $adminEmail = $config['merchant']['email'] ?? 'pausa.massagens@gmail.com';
      $adminId = $notifyService->getUserIdByEmail($adminEmail);

      $notifyService->notifyAdminPaymentPending(
        $adminId,
        $successMethod,
        (float)$order['total'],
        $successRef,
        $user['name'] ?? 'Cliente'
      );

      // 3) Limpar carrinho (usa o service para consistência)
      $cartService->clear($userId);

      // 4) Mensagem de sucesso
      if ($successMethod === 'mbway') {
        $success = "Pedido MB WAY criado. Agora falta pagar (manual) até termos a API real ativa.";
      } else {
        $success = "Pedido registado! Aguarda confirmação.";
      }
    }

  } catch (Throwable $e) {
    $errors[] = "Erro: " . $e->getMessage();
  }
}
?>



<?php include __DIR__ . '/includes/header.php'; ?>

<div class="container py-4" style="max-width: 760px;">
  <h1 class="h4 mb-3">Finalizar pagamento</h1>

  <div class="card p-3 mb-3">
    <div class="d-flex justify-content-between">
      <span>Total</span>
      <strong><?= number_format($total, 2, ',', ' ') ?> €</strong>
    </div>
  </div>

  <?php if ($success): ?>
    <div class="alert alert-success">
      <div class="fw-semibold mb-1">Pedido registado ✅</div>
      <div><strong>Referência:</strong> <?= htmlspecialchars($successRef ?? '') ?></div>
      <div><strong>Método:</strong> <?= htmlspecialchars($successMethod ?? '') ?></div>
      <div class="mt-2 text-white-50 small">
        A tua compra ficou <strong>pendente</strong> até confirmação do administrador.
        Podes acompanhar em <a class="text-warning" href="purchases.php">Histórico de compras</a>.
      </div>
    </div>

    <?php if (($successMethod ?? '') === 'mbway'): ?>
      <div class="card p-3 mb-3">
        <div class="fw-semibold mb-1">MB Way (temporário/manual)</div>
        <div class="text-white-50 small">
          Envia o pagamento para o número configurado (futuro: será automático via ifthenpay).<br>
          Na descrição coloca: <strong class="text-white"><?= htmlspecialchars($successRef ?? '') ?></strong>
        </div>
      </div>
    <?php elseif (($successMethod ?? '') === 'transferencia'): ?>
      <div class="card p-3 mb-3">
        <div class="fw-semibold mb-1">Transferência bancária</div>
        <div class="text-white-50 small">
          IBAN: <strong class="text-white">PT50 0000 0000 0000 0000 0000 0</strong><br>
          Titular: <strong class="text-white">Christina</strong><br>
          Descrição: <strong class="text-white"><?= htmlspecialchars($successRef ?? '') ?></strong>
        </div>
      </div>
    <?php else: ?>
      <div class="card p-3 mb-3">
        <div class="fw-semibold mb-1">PayPal</div>
        <div class="text-white-50 small">
          Paga via link: <strong class="text-white">paypal.me/TEULINK</strong><br>
          Nota/descrição: <strong class="text-white"><?= htmlspecialchars($successRef ?? '') ?></strong>
        </div>
      </div>
    <?php endif; ?>

    <a href="purchases.php" class="btn btn-warning text-dark">Ver histórico</a>
    <a href="events.php" class="btn btn-outline-secondary ms-2">Voltar aos eventos</a>

  <?php else: ?>

    <?php if ($errors): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="card p-3">
      <div class="mb-3">
        <label class="form-label">Escolhe o método</label>

        <div class="form-check">
          <input class="form-check-input" type="radio" name="method" id="mbway" value="mbway" required>
          <label class="form-check-label" for="mbway">MB Way (pedido direto na app — quando API estiver ativa)</label>
        </div>

        <div class="mb-3 mt-2" id="mbwayBox" style="display:none;">
          <label class="form-label">Nº telemóvel do cliente (MB WAY)</label>
          <input type="tel" class="form-control" name="mbway_phone"
                placeholder="912345678" pattern="[0-9]{9}" maxlength="9">
          <div class="form-text text-white-50">O cliente recebe uma notificação na app MB WAY (quando a API estiver ativa).</div>
        </div>

        <div class="form-check mt-2">
          <input class="form-check-input" type="radio" name="method" id="paypal" value="paypal" required>
          <label class="form-check-label" for="paypal">PayPal</label>
        </div>

              <div class="form-check mt-2">
          <input class="form-check-input" type="radio" name="method" id="transferencia" value="transferencia" required>
          <label class="form-check-label" for="transferencia">Transferência bancária</label>
        </div>

        <div class="mt-3" id="transferenciaBox" style="display:none;">
          <label class="form-label">NIB para transferência</label>
          <div class="p-3 rounded border bg-dark">
            <strong>0010 0000 4655 0120 0010 7</strong>
          </div>
        </div>


      <div class="mb-3">
        <label class="form-label">Comprovativo (opcional)</label>
        <input type="file" name="proof" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
        <div class="form-text text-white-50">
          Podes enviar screenshot do MB Way ou comprovativo em PDF.
        </div>
      </div>

      <button class="btn btn-warning text-dark">Confirmar pedido</button>
    </form>

  <?php endif; ?>
</div>

<script>
(function(){
  const mbway = document.getElementById('mbway');
  const box = document.getElementById('mbwayBox');
  const phone = document.querySelector('input[name="mbway_phone"]');

  function toggle(){
    const on = mbway && mbway.checked;
    if (box) box.style.display = on ? 'block' : 'none';
    if (phone) phone.required = !!on;
  }

  document.addEventListener('change', (e) => {
    if (e.target && e.target.name === 'method') toggle();
  });

  toggle();
})();
</script>
<script>
  const transferenciaRadio = document.getElementById('transferencia');
  const transferenciaBox = document.getElementById('transferenciaBox');

  transferenciaRadio.addEventListener('change', () => {
    transferenciaBox.style.display = 'block';
  });

  // esconder se escolher outro método
  document.querySelectorAll('input[name="method"]').forEach(radio => {
    radio.addEventListener('change', () => {
      if (!transferenciaRadio.checked) {
        transferenciaBox.style.display = 'none';
      }
    });
  });
</script>



<?php include __DIR__ . '/includes/footer.php'; ?>
