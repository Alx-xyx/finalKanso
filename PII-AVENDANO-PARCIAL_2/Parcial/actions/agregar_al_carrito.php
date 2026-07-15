<?php

//? Hago un session status para saber si se hizo un SessionStart, si no lo tengo lo llamo en esta instancia
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

//? Me traigo las variables de productId y cantidad del post para esto
$productId = $_POST['product_id'] ?? null;
$cantidad = $_POST['cantidad'] ?? 1;

//? En caso de que: falte el id, el id no sea un numero, la cantidad no sea un numero o la cantidad sea menor a 1, me tira un error
if (!$productId || !is_numeric($productId) || !is_numeric($cantidad) || (int) $cantidad < 1) {
    header("Location: ../index.php?sec=products&status=error_carrito");
    exit;
}

$productId = (int)$productId;
$cantidad = (int)$cantidad;

//? Chequeo si no existe carrito dentro del array de Session, si no existe la crea como un array vacio (o sea, cuando un usuario compra algo por primera vez)
if(!isset($_SESSION['carrito'])){
    $_SESSION['carrito'] = [];
}

//? Parecido al isset de arriba, solo que uso el product id y lo seteo a 0 para indicar que no tiene ningun producto de ese Id en el carrito (por ahora)
if(!isset($_SESSION['carrito'][$productId])){
    $_SESSION['carrito'][$productId] = 0;
}

$_SESSION['carrito'][$productId] += $cantidad;

header("Location: ../index.php?sec=product&id=" . $productId . "&status=agregado");

exit;