<?php
require './conexion.php';

// BORRAR (GET)
if (isset($_GET['borrar'])) {
    $stmt = $pdo->prepare('DELETE FROM usuarios WHERE id = :id');
    $stmt->execute(['id' => $_GET['borrar']]);
    header('Location: 611.php');
    exit;
}

// GUARDAR EDICIÓN
if (isset($_POST['guardar'])) {
    $stmt = $pdo->prepare('UPDATE usuarios SET nombre = :nombre, email = :email WHERE id = :id');
    $stmt->execute([
        'nombre' => $_POST['nombre'],
        'email'  => $_POST['email'],
        'id'     => $_POST['id'],
    ]);
    header('Location: 611.php');
    exit;
}

// AGREGAR
if (isset($_POST['agregar'])) {
    $stmt = $pdo->prepare('INSERT INTO usuarios (nombre, email, contra) VALUES (:nombre, :email, :pass)');
    $stmt->execute([
        'nombre' => $_POST['nombre'],
        'email'  => $_POST['email'],
        'pass'   => $_POST['pass'],
    ]);
    header('Location: 611.php');
    exit;
}

// EDITAR (GET): buscamos el usuario para rellenar el formulario
$editar = null;
if (isset($_GET['editar'])) {
    $stmt = $pdo->prepare('SELECT id, nombre, email FROM usuarios WHERE id = :id');
    $stmt->execute(['id' => $_GET['editar']]);
    $editar = $stmt->fetch(PDO::FETCH_ASSOC);
}

// LISTA
$usuarios = $pdo->query('SELECT id, nombre, email FROM usuarios')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios</title>
</head>
<body>
    <h3>Usuarios</h3>
    <table border="1">
        <tr><th>Nombre</th><th>Email</th><th>Editar</th><th>Borrar</th></tr>
        <?php foreach ($usuarios as $u): ?>
            <tr>
                <td><?= htmlspecialchars($u['nombre']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><a href="index.php?editar=<?= $u['id'] ?>">Editar</a></td>
                <td><a href="index.php?borrar=<?= $u['id'] ?>">Borrar</a></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <?php if ($editar): ?>
        <h3>Editar usuario</h3>
        <form method="post">
            <input type="hidden" name="id" value="<?= $editar['id'] ?>">
            Nombre: <input type="text" name="nombre" value="<?= htmlspecialchars($editar['nombre']) ?>"><br>
            Email: <input type="text" name="email" value="<?= htmlspecialchars($editar['email']) ?>"><br>
            <button name="guardar">Guardar</button>
        </form>
    <?php else: ?>
        <h3>Agregar usuario</h3>
        <form method="post">
            Nombre: <input type="text" name="nombre"><br>
            Email: <input type="text" name="email"><br>
            Contraseña: <input type="password" name="pass"><br>
            <button name="agregar">Agregar</button>
        </form>
    <?php endif; ?>
</body>
</html>