<?php
require_once("../../classes/Conexion.php");
require_once("../../classes/Usuario.php");
require_once("../classes/Autenticacion.php");

$email = $_POST['email'] ?? '';
$password = $_POST['clave'] ?? '';

if (empty($email) || empty($password)) {
    header("Location: ../index.php?sec=login&status=faltan_datos");
    exit;
}

if (Autenticacion::login($email, $password)) {
    header("Location: ../index.php?sec=home");
    exit;
} else {
    header("Location: ../index.php?sec=login&status=error");
    exit;
}