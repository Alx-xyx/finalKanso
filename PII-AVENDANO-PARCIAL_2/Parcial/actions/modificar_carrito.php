<?php

//? Hago un session status para saber si se hizo un SessionStart, si no lo tengo lo llamo en esta instancia
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

//? Busco estas variables, si no existen las seteo como null
$productId = $_POST['product_id'] ?? null;
$cantidad = $_POST['cantidad'] ?? null;

//? Analizo si: hay Id, si este es un numero y si la cantidad tambien es un numero. Si es asi 
if ($productId && is_numeric($productId) && is_numeric($cantidad)) {
    $productId = (int)$productId;
    $cantidad = (int)$cantidad;

//? Aca si la cantidad es menor que 1 directamente se elimina del carrito por medio del unset que busca en session y le saca el productId 
//? ya que no hay cantidad con la que trabajar, si no, se le da esa cantidad a carrito
    if ($cantidad < 1) {
        unset($_SESSION['carrito'][$productId]);
    } else {
        $_SESSION['carrito'][$productId] = $cantidad;
    }
}

header("Location: ../index.php?sec=carrito");
exit;