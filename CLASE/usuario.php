<?php
class Usuario {

    // Los mismos datos que las columnas de la tabla
    public $id;
    public $nombre;
    public $email;
    public $contra;

    // Se ejecuta al hacer: new Usuario(...)
    public function __construct($id = null, $nombre = '', $email = '', $contra = '') {
        $this->id     = $id;
        $this->nombre = $nombre;
        $this->email  = $email;
        $this->contra = $contra;
    }

    // ---------- Cosas que hace UN usuario ----------

    // Guarda este usuario nuevo en la base de datos
    public function guardar($pdo) {
        $stmt = $pdo->prepare('INSERT INTO usuarios (nombre, email, contra) VALUES (:nombre, :email, :contra)');
        $stmt->execute([
            'nombre' => $this->nombre,
            'email'  => $this->email,
            'contra' => $this->contra,
        ]);
    }

    // Cambia el nombre y el email de este usuario en la base de datos
    public function actualizar($pdo) {
        $stmt = $pdo->prepare('UPDATE usuarios SET nombre = :nombre, email = :email WHERE id = :id');
        $stmt->execute([
            'nombre' => $this->nombre,
            'email'  => $this->email,
            'id'     => $this->id,
        ]);
    }

    // Borra este usuario de la base de datos
    public function borrar($pdo) {
        $stmt = $pdo->prepare('DELETE FROM usuarios WHERE id = :id');
        $stmt->execute(['id' => $this->id]);
    }

    // Comprueba si la contraseña escrita es la de este usuario
    public function verificarPassword($pass) {
        return password_verify($pass, $this->contra);
    }

    // ---------- Cosas que se piden a la clase (static) ----------
    // Se usan así: Usuario::todos($pdo)

    // Devuelve una lista con todos los usuarios
    public static function todos($pdo) {
        $filas = $pdo->query('SELECT id, nombre, email, contra FROM usuarios')->fetchAll(PDO::FETCH_ASSOC);

        $lista = [];
        foreach ($filas as $f) {
            $lista[] = new Usuario($f['id'], $f['nombre'], $f['email'], $f['contra']);
        }
        return $lista;
    }

    // Busca un usuario por su id. Devuelve el usuario o null si no existe
    public static function buscarPorId($pdo, $id) {
        $stmt = $pdo->prepare('SELECT id, nombre, email, contra FROM usuarios WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $f = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($f) {
            return new Usuario($f['id'], $f['nombre'], $f['email'], $f['contra']);
        }
        return null;
    }

    // Busca un usuario por su email. Devuelve el usuario o null si no existe
    public static function buscarPorEmail($pdo, $email) {
        $stmt = $pdo->prepare('SELECT id, nombre, email, contra FROM usuarios WHERE email = :email');
        $stmt->execute(['email' => $email]);
        $f = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($f) {
            return new Usuario($f['id'], $f['nombre'], $f['email'], $f['contra']);
        }
        return null;
    }
}