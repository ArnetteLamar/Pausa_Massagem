<?php
echo "<pre>";
var_dump($_SERVER['REQUEST_METHOD']);
var_dump($_SESSION['cart'] ?? null);
var_dump($_POST);
echo "</pre>";
exit;
