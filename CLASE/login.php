<?php
session_start();
require '../conexion.php';
require 'usuario.php';    

$error = '';

if (isset($_POST['entrar'])) {
    $email = trim($_POST['email']);
    $pass  = $_POST['pass'];

    // A) Comprobar que no haya campos vacíos
    if ($email == '' || $pass == '') {
        $error = 'Rellena todos los campos.';
    } else {
        // Buscar el usuario por su email (devuelve un Usuario o null)
        $usuario = Usuario::buscarPorEmail($pdo, $email);

        // B) Si existe y la contraseña es correcta
        if ($usuario && $usuario->verificarPassword($pass)) {
            // C) Guardar en la sesión y redirigir al panel
            $_SESSION['id'] = $usuario->id;
            $_SESSION['nombre'] = $usuario->nombre;
            header('Location: panel.php');
            exit;
        } else {
            $error = 'Email o contraseña incorrectos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h1>Iniciar sesión</h1>

    <?php if ($error != ''): ?>
        <p style="color:red;">⚠ <?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" novalidate>
        <input type="text" name="email" placeholder="Email"><br>
        <input type="password" name="pass" placeholder="Contraseña"><br>
        <button name="entrar">Entrar</button>
    </form>
</body>
</html>