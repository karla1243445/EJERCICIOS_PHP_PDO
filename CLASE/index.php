<?php
require '../conexion.php';
require 'usuario.php';

// BORRAR (GET)
if (isset($_GET['borrar'])) {
    $u = Usuario::buscarPorId($pdo, $_GET['borrar']);
    if ($u) {
        $u->borrar($pdo);
    }
    header('Location: index.php');
    exit;
}

// GUARDAR EDICIÓN
if (isset($_POST['guardar'])) {
    $u = new Usuario($_POST['id'], $_POST['nombre'], $_POST['email']);
    $u->actualizar($pdo);
    header('Location: index.php');
    exit;
}

// AGREGAR (la contraseña se guarda encriptada)
if (isset($_POST['agregar'])) {
    $hash = password_hash($_POST['pass'], PASSWORD_DEFAULT);
    $u = new Usuario(null, $_POST['nombre'], $_POST['email'], $hash);
    $u->guardar($pdo);
    header('Location: index.php');
    exit;
}

// EDITAR (GET): buscamos el usuario para rellenar el formulario
$editar = null;
if (isset($_GET['editar'])) {
    $editar = Usuario::buscarPorId($pdo, $_GET['editar']);
}

// LISTA
$usuarios = Usuario::todos($pdo);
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
                <td><?= htmlspecialchars($u->nombre) ?></td>
                <td><?= htmlspecialchars($u->email) ?></td>
                <td><a href="index.php?editar=<?= $u->id ?>">Editar</a></td>
                <td><a href="index.php?borrar=<?= $u->id ?>">Borrar</a></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <?php if ($editar): ?>
        <h3>Editar usuario</h3>
        <form method="post">
            <input type="hidden" name="id" value="<?= $editar->id ?>">
            Nombre: <input type="text" name="nombre" value="<?= htmlspecialchars($editar->nombre) ?>"><br>
            Email: <input type="text" name="email" value="<?= htmlspecialchars($editar->email) ?>"><br>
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