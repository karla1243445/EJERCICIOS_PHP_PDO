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
    ///////////////////////////////////
    if(isset($_POST['nombreForm']) && isset($_POST['emailForm']) && 
    isset($_POST['contraForm'])){
        $nombre= $_POST['nombreForm'];
        $email= $_POST['emailForm']; 
        $pass= $_POST['contraForm'];

        if(empty($nombre)){
            echo "el campo nombre esta vacio";
            echo "<br>";
        }
        if(empty($email)){
            echo "el campo email esta vacio";
            echo "<br>";
        }
        if(empty($pass)){
            echo "la contraseña es obligatoria";
            echo "<br>";
        }

        if(!empty($nombre) && !empty($email) && !empty($pass) ){
            $sqlCorreo = 'SELECT email from usuarios where email = :correo LIMIT 1';
        $stmtCorreo = $pdo->prepare($sqlCorreo);
        $stmtCorreo -> execute(['correo'=>$email]);
        $correoIgual = $stmtCorreo->fetchColumn();
        if($correoIgual!== false){
            echo "<p>Ese correo ya existe</p>";
        }else{
            $sql2='insert into usuarios (nombre, email, contra)
        values (:nombre, :email, :pass)';

        $stmt2= $pdo->prepare($sql2);
        $valores = $stmt2->execute(['nombre' => $nombre,
                                    'email'=>$email,
                                    'pass'=>$pass]);
        
        }
        }


    }




    function comprobarContrasenia($valorContrasena){
        // 8 caracteres , 1 numero, 1 letra mayusculas, 1 letra minuscula, 
        // caracter especial 
        $patron= "/ /";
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
    <form method= 'post' action="">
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
