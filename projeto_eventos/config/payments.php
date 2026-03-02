<?php
// config/payments.php

return [

  'environment' => 'sandbox',

  'ifthenpay' => [
    'mbway' => [
      'api_key' => '',
      'endpoint' => 'https://api.ifthenpay.com/spg/payment/mbway'
    ],
    'multibanco' => [
      'entity' => '',
      'subentity' => '',
      'api_key' => '',
      'endpoint' => 'https://api.ifthenpay.com/spg/payment/multibanco'
    ],
  ],

  'paypal' => [
    'client_id' => '',
    'secret' => ''
  ],

  'merchant' => [
    'name' => 'Pausa Massagem',
    'email' => 'pausa.massagens@gmail.com',
    'mbway_phone' => '922274522'
  ]
];
