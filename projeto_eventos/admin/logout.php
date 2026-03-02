<?php
require_once __DIR__ . '/../includes/auth.php';

logout_user();

HEADER('Location: index.php');
exit;