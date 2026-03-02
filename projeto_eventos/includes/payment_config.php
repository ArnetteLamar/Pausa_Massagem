<?php
// includes/payment_config.php

// ⚠️ Coloca aqui a tua API KEY da euPago SANDBOX (mais tarde trocas pela de produção)
define('EUPAGO_APIKEY', 'COLOCA_AQUI_A_TUA_APIKEY_SANDBOX');

// Sandbox (para testes). Em produção: https://eupago.pt/... (a doc indica endpoints)
define('EUPAGO_MBWAY_URL', 'https://sandbox.eupago.pt/api/v1.02/mbway/create');
