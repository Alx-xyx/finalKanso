<?php

/**
 * Clase Usuario
 *
 * Representa un usuario del sistema (cliente o admin) y maneja
 * su persistencia en la tabla `usuarios`.
 */

//! Mi clase usuario con todas las variables que pueda llegar a usar
class Usuario
{
    private $usuario_id;
    private $nombre;
    private $apellido;
    private $email;
    private $password;
    private $rol;


    //? De aca para abajo son mis getters para poder obtener los datos de mi usuario

    public function getId()
    {
        return $this->usuario_id;
    }
    public function getNombre()
    {
        return $this->nombre;
    }
    public function getApellido()
    {
        return $this->apellido;
    }
    public function getEmail()
    {
        return $this->email;
    }
    public function getRol()
    {
        return $this->rol;
    }

    /**
     * Busca un usuario por email. Devuelve null si no existe.
     */
    //* Funcion para obtener un usuario por su email, devuelve null si no existe
    public static function getByEmail(string $email): ?Usuario
    {
        $conexion = (new Conexion())->getConexion();
        $query = "SELECT usuario_id, nombre, apellido, email, password, rol
        FROM usuarios WHERE email = :email";
        $stmt = $conexion->prepare($query);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        $stmt->execute(['email' => $email]);
        $usuario = $stmt->fetch();
        return $usuario ?: null;
    }

    /**
     * Da de alta un nuevo usuario, cifrando la contraseña con password_hash.
     */
    //* Funcion para insertar un usuario en la base de datos, cifrando la contraseña con password_hash
    public static function insert(string $nombre, string $apellido, string $email, string $passwordPlano, string $rol = 'cliente'): void
    {
        $conexion = (new Conexion())->getConexion();
        $hash = password_hash($passwordPlano, PASSWORD_DEFAULT);

        $query = "INSERT INTO usuarios (nombre, apellido, email, password, rol)
        VALUES (:nombre, :apellido, :email, :password, :rol)";
        $stmt = $conexion->prepare($query);
        $stmt->execute([
            'nombre' => $nombre,
            'apellido' => $apellido,
            'email' => $email,
            'password' => $hash,
            'rol' => $rol
        ]);
    }

    /**
     * Verifica una contraseña en texto plano contra el hash guardado.
     */
    //* Funcion para verificar la contraseña en texto plano contra el hash guardado
    public function verificarPassword(string $passwordPlano): bool
    {
        return password_verify($passwordPlano, $this->password);
    }
}
