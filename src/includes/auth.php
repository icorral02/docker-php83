<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Comprobar si existe una sesión autenticada
function usuarioAutenticado() {
    return isset($_SESSION['id_usuario']);
}

// Proteger páginas que requieren autenticación
function requerirAutenticacion() {

    if (!usuarioAutenticado()) {
        header('Location: /auth/login.php');
        exit;
    }

}