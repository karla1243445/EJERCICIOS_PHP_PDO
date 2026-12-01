<?php
require  '../conexionClase.php';

    $sql1= 'select nombre from usuarios ';
    $stmt= $pdo->query($sql1);
    $filas= $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<ul>";
    foreach($filas as $fila){
        echo "<li> {$fila}</li>";
    }
    echo "</ul>";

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
        <button>Agregar</button>
    <form>
</body>
</html>
