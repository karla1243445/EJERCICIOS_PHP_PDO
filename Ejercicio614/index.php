<?php
//require  '../conexionClase.php';
require '../conexion.php';
    $sql1= 'select nombre from usuarios ';
    $stmt= $pdo->query($sql1);
    $filas= $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<table border='1'>";
    echo "<tr><th>Nombre</th></tr>";
    foreach($filas as $fila){
        echo "<tr><td>{$fila}</td></tr>";
    }
    echo "</table>";
    ///////////////////////////////////
    //password_verify
    //
    if(isset($_POST['nombreForm']) && isset($_POST['emailForm']) && 
    isset($_POST['contraForm']) && isset($_POST['contraRepetida'])){
        $nombre= $_POST['nombreForm'];
        $email= $_POST['emailForm']; 
        $pass= $_POST['contraForm'];
        $passRep = $_POST['contraRepetida'];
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
        if(empty($passRep) ){
            echo "debes repetir tu contraseña";
        }
        if($pass !== $passRep){
            echo "las constraseñas no coinciden";
        }

        if(!empty($nombre) && !empty($email) && !empty($pass) ){
            $sqlCorreo = 'SELECT email from usuarios where email = :correo LIMIT 1';
            $stmtCorreo = $pdo->prepare($sqlCorreo);
            $stmtCorreo -> execute(['correo'=>$email]);
            $correoIgual = $stmtCorreo->fetchColumn();
            if($correoIgual=== false){
                // comprobar la contraseña
                if(comprobarContrasenia($pass)){

                    $sql2='insert into usuarios (nombre, email, contra)
                    values (:nombre, :email, :pass)';

                    $stmt2= $pdo->prepare($sql2);
                    $encriptada = password_hash($pass, PASSWORD_DEFAULT);
                    $valores = $stmt2->execute(['nombre' => $nombre,
                                                'email'=>$email,
                                                'pass'=>$encriptada]);
                    echo "<p>Usuario agregado</p>";
                }else{
                    echo"tu contraseña debe tener 8 caracteres , 1 numero, 1 letra mayusculas, 1 letra minuscula y caracter especial ";
                }
            }else{
                echo "<p>Ese correo ya existe</p>";
            
            }
        }


    }




    function comprobarContrasenia($valorContrasena){
        
        $patron = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';
        return preg_match($patron, $valorContrasena);
    }
// contraseña
// Ab*12345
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
    <form method= 'post' action="" >
        <label>Nombre: </label>
        <input type="text" name= "nombreForm">
        <br>
        <label>Email: </label>
        <input type="text" name= "emailForm">
        <br>
        <label>Contraseña: </label>
        <input type="text" name= "contraForm">
        <br>
        <label>Repetir contraseña: </label>
        <input type="text" name= "contraRepetida">
        <br>
        <button>Agregar</button>
    <form>
</body>
</html>
