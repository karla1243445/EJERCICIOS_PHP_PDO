<?php
declare(strict_types=1);
session_start();

if (!isset($_SESSION['id'])) {
    header('Location: ../Ejercicio615/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de control</title>
</head>
<body>
    <h1>Panel de control</h1>
    <p>Bienvenido, <strong><?= htmlspecialchars($_SESSION['nombre']) ?></strong></p>
    <p>Tu ID de usuario es: <?= (int) $_SESSION['id'] ?></p>

    <p><a href="logout.php">Cerrar sesión</a></p>
</body>
</html>