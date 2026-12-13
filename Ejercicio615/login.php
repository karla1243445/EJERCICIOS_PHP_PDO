<?php
declare(strict_types=1);
session_start();
require '../conexion.php';

// Si ya hay sesión iniciada, directo al panel
if (isset($_SESSION['id'])) {
    header('Location: ../Ejercicio616/panel.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['emailForm'] ?? '');
    $pass  = $_POST['contraForm'] ?? '';

    // A) Comprobaciones básicas
    if ($email === '' || $pass === '') {
        $error = 'Rellena el email y la contraseña.';
    } else {
        // Buscar al usuario por email
        $stmt = $pdo->prepare('SELECT id, nombre, contra FROM usuarios WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);   // false si no existe

        $loginCorrecto = false;

        if ($usuario !== false) {
            // B) Comprobar la contraseña con password_verify()
            if (password_verify($pass, $usuario['contra'])) {
                $loginCorrecto = true;

            // ---- BLOQUE TEMPORAL (borrar cuando todos estén hasheados) ----
            } elseif (hash_equals($usuario['contra'], $pass)) {
                $nuevoHash = password_hash($pass, PASSWORD_DEFAULT);
                $upd = $pdo->prepare('UPDATE usuarios SET contra = :hash WHERE id = :id');
                $upd->execute([':hash' => $nuevoHash, ':id' => $usuario['id']]);
                $loginCorrecto = true;
            }
            // ---------------------------------------------------------------
        }

        // C) Si existe y la contraseña es correcta
        if ($loginCorrecto) {
            session_regenerate_id(true);
            $_SESSION['id']     = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];

            header('Location: ../Ejercicio616/panel.php');
            exit;
        }

        $error = 'Email o contraseña incorrectos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>.error { color: red; }</style>
</head>
<body>
    <h1>Iniciar sesión</h1>

    <?php if ($error !== ''): ?>
        <p class="error">⚠ <?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form action="" method="post" novalidate>
        <input type="text" name="emailForm" placeholder="Email" value="<?= htmlspecialchars($email) ?>">
        <br>
        <input type="password" name="contraForm" placeholder="Contraseña">
        <br>
        <button type="submit">Entrar</button>
    </form>
</body>
</html>