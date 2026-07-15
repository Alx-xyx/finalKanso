<?php

require_once __DIR__ . "/../../classes/Conexion.php";
require_once __DIR__ . "/../../classes/Usuario.php";
require_once __DIR__ . "/../../classes/Autenticacion.php";

$status = $_GET['status'] ?? null;

?>

<section class="container">
    <form action="actions/login_action.php" method="post">
        <h1 class="h3 mb-3 fw-normal">Iniciar Sesión</h1>

        <?php if ($status === 'error'): ?>
            <div class="alert alert-danger">Usuario o contraseña incorrectos.</div>
        <?php elseif ($status === 'faltan_datos'): ?>
            <div class="alert alert-warning">Completá todos los campos.</div>
        <?php elseif ($status === 'denegado'): ?>
            <div class="alert alert-warning">Necesitás iniciar sesión como admin para acceder.</div>
        <?php endif; ?>

        <div class="form-floating m-3">
            <input type="email" class="form-control" id="floatingInput" placeholder="Email" name="email" required>
            <label for="floatingInput">Email</label>
        </div>
        <div class="form-floating m-3">
            <input type="password" class="form-control" id="floatingPassword" placeholder="Clave" name="clave" required>
            <label for="floatingPassword">Clave</label>
        </div>
        <input type="submit" value="Login" class="btn btn-primary w-100 py-2 m-3">
    </form>
</section>