<?php

//? Hago un session status para saber si se hizo un SessionStart, si no lo tengo lo llamo en esta instancia
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//? Busco esta variable, si no existe la seteo como null
$productId = $_GET['product_id'] ?? null;

//? Analizo si: hay productId y si es un numero, si es, se borra del carrito basicamente
if ($productId && is_numeric($productId)) {
    unset($_SESSION['carrito'][(int)$productId]);
}

header("Location: ../index.php?sec=carrito");
exit;
