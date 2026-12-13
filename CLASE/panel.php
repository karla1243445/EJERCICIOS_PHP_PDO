<?php
session_start();
require '../conexion.php';
require 'usuario.php';  

// Si no hay sesión, mandamos al login
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

// Cargamos al usuario que ha iniciado sesión
$usuario = Usuario::buscarPorId($pdo, $_SESSION['id']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de control</title>
</head>
<body>
    <h1>Panel de control</h1>
    <p>Bienvenido, <?= htmlspecialchars($usuario->nombre) ?></p>
    <p>Tu email es: <?= htmlspecialchars($usuario->email) ?></p>
    <p>Tu ID es: <?= $usuario->id ?></p>
    <a href="logout.php">Cerrar sesión</a>
</body>
</html>