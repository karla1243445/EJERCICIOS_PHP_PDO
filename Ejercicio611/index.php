<?php
/* <?php
declare(strict_types=1);
require '../conexion.php';

if (
    isset($_POST['nombreForm'], $_POST['emailForm'], $_POST['contraForm'])
) {
    $nombre = trim($_POST['nombreForm']);
    $email = trim($_POST['emailForm']);
    $pass = $_POST['contraForm'];

    $sqlInsert = 'INSERT INTO usuarios (nombre, email, contra)
                  VALUES (:nombre, :email, :pass)';
    $stmtInsert = $pdo->prepare($sqlInsert);
    $stmtInsert->execute([
        'nombre' => $nombre,
        'email'  => $email,
        'pass'   => $pass,
    ]);

    header('Location: index.php');
    exit;
}

$sqlListado = 'SELECT id, nombre FROM usuarios ORDER BY id';
$stmtListado = $pdo->query($sqlListado);
$usuarios = $stmtListado->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 611 - Usuarios</title>
</head>
<body>
    <h3>Usuarios</h3>

    <table border="1">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Editar</th>
                <th>Borrar</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td><?php echo htmlspecialchars((string) $usuario['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <a href="editar.php?id=<?php echo (int) $usuario['id']; ?>">Editar</a>
                    </td>
                    <td>
                        <a href="borrar.php?id=<?php echo (int) $usuario['id']; ?>">Borrar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h3>Agregar usuarios</h3>
    <form method="post" action="">
        <label>Nombre: </label>
        <input type="text" name="nombreForm">
        <br>
        <label>Email: </label>
        <input type="text" name="emailForm">
        <br>
        <label>Contraseña: </label>
        <input type="password" name="contraForm">
        <br>
        <button type="submit">Agregar</button>
    </form>
</body>
</html>
*/
// "C:\xampp\htdocs\EJERCICIOS_PHP_PDO\Ejercicio611\index.php"
//require  '../conexionClase.php';


   /* $sql1= 'select id, nombre from usuarios ';
    $stmt= $pdo->query($sql1);
    $filas= $stmt->fetchAll();
    

    if(isset($_POST['nombreForm']) && isset($_POST['emailForm']) && 
    isset($_POST['contraForm'])){
        $nombre= $_POST['nombreForm'];
        $email= $_POST['emailForm']; 
        $pass= $_POST['contraForm'];

        $sql2='insert into usuarios (nombre, email, contra)
        values (:nombre, :email, :pass)';

        $stmt2= $pdo->prepare($sql2);
        $valores = $stmt2->execute(['nombre' => $nombre,
                                    'email'=>$email,
                                    'pass'=>$pass]);
        

        

    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Agregar usuarios</h3>
    <table border="1">
        <tbody>
            <?php foreach($filas as $fila): ?>
            <tr>
                <td><?= htmlspecialchars($fila['nombre']) ?></td>
                <td>editar</td>
                <td>borrar</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>





    <form method= 'get' action="">
        <label>Nombre: </label>
        <input type="text" name= "nombreForm">
        <br>
        <label>Email: </label>
        <input type="text" name= "emailForm">
        <br>
        <label>Contraseña: </label>
        <input type="text" name= "contraForm">
        <br>
        <button name="btnAgregar">Agregar</button>
    </form>
</body>
</html>

*/


require '../conexion.php';
if (isset($_GET['accion']) && $_GET['accion'] === 'borrar' && isset($_GET['id'])) {
    $idBorrar = (int) $_GET['id'];
    
    $sqlBorrar = 'DELETE FROM usuarios WHERE id = :id';
    $stmtBorrar = $pdo->prepare($sqlBorrar);
    $stmtBorrar->execute([':id' => $idBorrar]);
    
    // Redirigimos a la misma página sin los parámetros GET para que la URL quede limpia
    header('Location: index.php'); 
    exit;
}
$usuarioEditar = null;
if (isset($_GET['accion']) && $_GET['accion'] === 'editar' && isset($_GET['id'])) {
    $idEditar = (int) $_GET['id'];
    
    // Buscamos al usuario en la BD
    $stmtEditar = $pdo->prepare('SELECT id, nombre FROM usuarios WHERE id = :id');
    $stmtEditar->execute([':id' => $idEditar]);
    $usuarioEditar = $stmtEditar->fetch();
}

// 1) Procesar INSERT (POST) antes de cargar la lista
if (isset($_POST['btnAgregar'])) {
    $nombre = trim($_POST['nombreForm'] ?? '');
    $email  = trim($_POST['emailForm'] ?? '');
    $pass   = $_POST['contraForm'] ?? '';

    if ($nombre !== '' && $email !== '' && $pass !== '') {
        $sql = 'INSERT INTO usuarios (nombre, email, contra) VALUES (:nombre, :email, :pass)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre' => $nombre,
            ':email'  => $email,
            ':pass'   => $pass,
        ]);
        header('Location: index.php');
        exit;
    }
}

// 2) Cargar lista (GET)
$stmt = $pdo->query('SELECT id, nombre FROM usuarios ORDER BY id');
$filas = $stmt->fetchAll();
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
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Editar</th>
                <th>Borrar</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($filas as $fila): ?>
                <tr>
                    <td><?= htmlspecialchars($fila['nombre']) ?></td>
                    <td>
                        <a href="index.php?accion=editar&id=<?= (int) $fila['id'] ?>">Editar</a>
                    </td>
                    <td>
                        <a href="index.php?accion=borrar&id=<?= (int) $fila['id'] ?>">Borrar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h3>Agregar usuarios</h3>
    <form method="post" action="">
        <label>Nombre: </label>
        <input type="text" name="nombreForm" required>
        <br>
        <label>Email: </label>
        <input type="text" name="emailForm" required>
        <br>
        <label>Contraseña: </label>
        <input type="password" name="contraForm" required>
        <br>
        <button type="submit" name="btnAgregar">Agregar</button>
    </form>
</body>
</html>
