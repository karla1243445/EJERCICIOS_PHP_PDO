<?php
session_start();
session_destroy();   // borra la sesión
header('Location: ../Ejercicio615/login.php');
exit;