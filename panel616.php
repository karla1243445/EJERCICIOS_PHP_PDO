<?php
session_start();

// Si no hay sesión, mandamos al login
if (!isset($_SESSION['id'])) {
    header('Location: ../Ejercicio615/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de control</title>
</head>
<body>
    <h1>Panel de control</h1>
    <p>Bienvenido, <?= htmlspecialchars($_SESSION['nombre']) ?></p>
    <p>Tu ID es: <?= $_SESSION['id'] ?></p>
    <a href="logout.php">Cerrar sesión</a>
</body>
</html>