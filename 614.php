<?php
require './conexion.php';

$errores = [];
$ok = false;
$nombre = '';
$email = '';

if (isset($_POST['enviar'])) {
    $nombre  = trim($_POST['nombre']);
    $email   = trim($_POST['email']);
    $pass    = $_POST['pass'];
    $passRep = $_POST['passRep'];

    // Nombre
    if ($nombre == '') {
        $errores['nombre'] = 'El nombre es obligatorio.';
    }

    // Email
    if ($email == '') {
        $errores['email'] = 'El email es obligatorio.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = :email');
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) {
            $errores['email'] = 'Ese correo ya está registrado.';
        }
    }

    // Contraseña
    if ($pass == '') {
        $errores['pass'] = 'La contraseña es obligatoria.';
    } elseif (strlen($pass) < 8) {
        $errores['pass'] = 'La contraseña debe tener al menos 8 caracteres.';
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $pass)) {
        $errores['pass'] = 'Debe tener 1 minúscula, 1 mayúscula, 1 número y 1 carácter especial.';
    }

    // Repetir contraseña
    if ($passRep == '') {
        $errores['passRep'] = 'Debes repetir la contraseña.';
    } elseif ($pass != $passRep) {
        $errores['passRep'] = 'Las contraseñas no coinciden.';
    }

    // Si no hay errores, guardamos con la contraseña encriptada
    if (empty($errores)) {
        $stmt = $pdo->prepare('INSERT INTO usuarios (nombre, email, contra) VALUES (:nombre, :email, :pass)');
        $stmt->execute([
            'nombre' => $nombre,
            'email'  => $email,
            'pass'   => password_hash($pass, PASSWORD_DEFAULT),
        ]);
        $ok = true;
        $nombre = '';
        $email = '';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Usuario</title>
</head>
<body>
    <h1>Registrar Usuario</h1>

    <?php if ($ok): ?>
        <p style="color:green;">✔ Usuario registrado.</p>
    <?php elseif ($errores): ?>
        <p style="color:orange;">⚠ Revisa los campos marcados.</p>
    <?php endif; ?>

    <form action="" method="post" novalidate>
        <input type="text" name="nombre" placeholder="Nombre" value="<?= htmlspecialchars($nombre) ?>">
        <span style="color:orange;"><?= $errores['nombre'] ?? '' ?></span><br>

        <input type="text" name="email" placeholder="Email" value="<?= htmlspecialchars($email) ?>">
        <span style="color:orange;"><?= $errores['email'] ?? '' ?></span><br>

        <input type="password" name="pass" placeholder="Contraseña">
        <span style="color:orange;"><?= $errores['pass'] ?? '' ?></span><br>

        <input type="password" name="passRep" placeholder="Repetir contraseña">
        <span style="color:orange;"><?= $errores['passRep'] ?? '' ?></span><br>

        <button name="enviar">Enviar</button>
    </form>
</body>
</html>