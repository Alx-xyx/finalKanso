<?php
require_once "../../classes/Usuario.php";

class Autenticacion
{

    public static function login(string $email, string $password): bool
    {
        $conexion = (new Conexion())->getConexion();
        $query = "SELECT usuario_id, nombre, password, rol FROM usuarios WHERE email = :email";
        $stmt = $conexion->prepare($query);
        $stmt->execute(['email' => $email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($password, $usuario['password'])) {
            session_start();
            $_SESSION['usuario_id'] = $usuario['usuario_id'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['rol'] = $usuario['rol'];
            return true;
        }
        return false;
    }

    public static function getNombreUsuario(): ?string
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        return $_SESSION['nombre'] ?? null;
    }

    public static function estaLogueado(): bool
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        return isset($_SESSION['usuario_id']);
    }

    public static function esAdmin(): bool
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        return self::estaLogueado() && $_SESSION['rol'] === 'admin';
    }

    public static function requireAdmin(): void
    {
        if (!self::esAdmin()) {
            header("Location: ../index.php?sec=login&status=denegado");
            exit;
        }
    }

    public static function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
    }
}
