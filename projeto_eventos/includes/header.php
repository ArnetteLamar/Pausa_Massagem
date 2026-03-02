<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/i18n.php';

$BASE_URL = '/projeto_eventos'; 



$user = current_user();
// --- CARRINHO: contador para badge (sempre definido) ---
$cartCount = 0;

if (is_logged_in()) {
  try {
    $stmtC = $pdo->prepare("SELECT COALESCE(SUM(quantity),0) FROM cart WHERE user_id = ?");
    $stmtC->execute([(int)($user['id'] ?? 0)]);
    $cartCount = (int)$stmtC->fetchColumn();
  } catch (Throwable $e) {
    $cartCount = 0; // fallback seguro
  }
}


$unreadCount = 0;
if (is_admin()) {
  $stmtN = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
  $stmtN->execute([(int)($user['id'] ?? 0)]);
  $unreadCount = (int)$stmtN->fetchColumn();
}

?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Eventos Bem-Estar</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/projeto_eventos/css/style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body class="site-dark">

<nav class="navbar navbar-expand-lg navbar-dark bg-black py-3">

    <div class="container">
        <!-- LOGO / BRAND -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
        <img src="<?= $BASE_URL ?>/assets/img/logo/logoo.png"

         alt="Logo"
         height="50"
         class="d-inline-block align-text-top">
       
</a>


        <a class="navbar-brand fw-semibold letter-spacing" href="index.php">
            <span class="me-1">Pausa</span><span class="text">Massagem</span><span class="ms-1"></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
   <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-2">

  <li class="nav-item">
    <a class="nav-link" href="massagem.php"><?= t('nav_massages') ?></a>

  </li>

        <!-- DROPDOWN EVENTOS -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="eventosDropdown" role="button"
   data-bs-toggle="dropdown" aria-expanded="false">
  <?= t('nav_events') ?>
</a>

<ul class="dropdown-menu dropdown-menu-dark shadow" aria-labelledby="eventosDropdown">
  <li><a class="dropdown-item" href="categoria.php?slug=retiro-yoga"><?= t('cat_retiro') ?></a></li>
  <li><a class="dropdown-item" href="categoria.php?slug=auto-massagem"><?= t('cat_auto') ?></a></li>
  <li><a class="dropdown-item" href="categoria.php?slug=master-2"><?= t('cat_master2') ?></a></li>
  <li><a class="dropdown-item" href="categoria.php?slug=formacao"><?= t('cat_formacao') ?></a></li>
  <li><hr class="dropdown-divider"></li>
  <li><a class="dropdown-item" href="events.php"><?= t('cat_all') ?></a></li>
</ul>

        </li>

        <li class="nav-item">
            <a class="nav-link" href="about.php"><?= t('nav_about') ?></a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="contact.php"><?= t('nav_contact') ?></a>
        </li>

        </ul>


            <!-- ÁREA DIREITA (LOGIN / USER) -->
            

                <!-- carrinho -->
                <?php if (is_logged_in()): ?>
                    <a href="cart.php" class="btn btn-outline-light btn-sm position-relative" title="Carrinho">
                    <i class="bi bi-cart3"></i>
                    <?php if ($cartCount > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark">
                        <?= $cartCount ?>
                        </span>
                    <?php endif; ?>
                    </a>
                
                <div class="nav-separator"></div>


                    <?php if (is_admin()): ?>
                        <a href="admin/index.php" class="btn btn-warning btn-sm">
                            <i class="bi bi-shield-lock me-1"></i> Admin
                        </a>
                        <div class="nav-separator"></div>
                        <?php if (is_admin()): ?>
                        
                        <?php endif; ?>

                    <?php endif; ?>

                    <?php $langQ = $_SESSION['lang'] ?? 'pt'; ?>

                        <div class="dropdown">
                        <button class="btn btn-outline-light btn-sm dropdown-toggle"
                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i>
                            <?= htmlspecialchars($user['name'] ?? t('nav_account')) ?>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="profile.php?lang=<?= htmlspecialchars($langQ) ?>"><?= t('nav_profile') ?></a></li>
                            <li><a class="dropdown-item" href="purchases.php?lang=<?= htmlspecialchars($langQ) ?>"><?= t('nav_history') ?></a></li>
                            <li><a class="dropdown-item" href="change_password.php?lang=<?= htmlspecialchars($langQ) ?>"><?= t('nav_change_password') ?></a></li>

                            <li><hr class="dropdown-divider"></li>

                            <li><a class="dropdown-item" href="logout.php?lang=<?= htmlspecialchars($langQ) ?>"><?= t('btn_logout') ?></a></li>
                        </ul>
                        </div>

                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-light btn-sm">
                      <i class="bi bi-box-arrow-in-right me-1"></i> <?= t('btn_login') ?>
                    </a>
                        <span class="btn-separator"></span>
                    <a href="register.php" class="btn btn-warning btn-sm">
                        <?= t('btn_register') ?>
                        </a>
                    <div class="d-flex align-items-center gap-3 ms-3 lang-switcher">

                    <?php endif; ?>

                    <!-- ✅ BANDEIRAS SEMPRE VISÍVEIS + ATIVA AUTOMÁTICA -->
                    <div class="d-flex align-items-center gap-3 ms-3 lang-switcher">
                          <?php if (is_admin()): ?>
                                <a href="admin/notifications.php" class="lang-btn position-relative" title="Notificações">
                                <i class="bi bi-bell text-white"></i>

                                <?php if (($unreadCount ?? 0) > 0): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark">
                                    <?= (int)$unreadCount ?>
                                    </span>
                                <?php endif; ?>
                                </a>
                            <?php endif; ?>
                   <?php
                    $current = $_SERVER['REQUEST_URI'];              // ex: /projeto_eventos/categoria.php?slug=retiro-yoga
                    $sep = (str_contains($current, '?')) ? '&' : '?';
                    ?>

                    <a href="<?= htmlspecialchars($current . $sep . 'lang=pt') ?>" class="lang-link"><img src="<?= $BASE_URL ?>/assets/img/logo/portugal.png" class="flag-icon" alt="EN"></a>
                    <span class="text-white-50">·</span>
                    <a href="<?= htmlspecialchars($current . $sep . 'lang=es') ?>" class="lang-link"><img src="<?= $BASE_URL ?>/assets/img/logo/espanha.png" class="flag-icon" alt="EN"></a>
                    <span class="text-white-50">·</span>
                    <a href="<?= htmlspecialchars($current . $sep . 'lang=en') ?>" class="lang-link"><img src="<?= $BASE_URL ?>/assets/img/logo/ingles.png" class="flag-icon" alt="EN"></a>
                    </div>

                    </div>

                                         


</div>

            </div>
        </div>
    </div>
</nav>


<div class="container py-4">
