<?php
declare(strict_types=1);
session_start();

// 1) Vaciamos los datos de la sesión
$_SESSION = [];

// 2) Borramos la cookie de sesión del navegador
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}

// 3) Destruimos la sesión en el servidor
session_destroy();

// 4) Volvemos al login
header('Location: ../Ejercicio615/login.php');
exit;