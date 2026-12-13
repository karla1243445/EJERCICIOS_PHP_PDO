<?php
session_start();
session_destroy();   // borra la sesión
header('Location: login.php');
exit;