<?php

require_once __DIR__ . '/../includes/auth.php';

// Vaciar las variables de sesión
$_SESSION = [];

// Destruir la sesión
session_destroy();

// Regresar al login
header('Location: /auth/login.php');
exit;
