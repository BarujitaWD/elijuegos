<?php
// 1. Iniciamos la sesión para que funcione en toda la web
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Verifica si el usuario está logueado
 */
function estaLogueado() {
    return isset($_SESSION['id_usuario']);
}

/**
 * Función para proteger páginas de usuarios no registrados
 */
function confirmarSesion() {
    if (!estaLogueado()) {
        header("Location: login.php");
        exit();
    }
}
/**
 * Función para proteger el Panel de Administración
 */
function confirmarAdmin() {
    // Primero verificamos que esté logueado
    confirmarSesion();
    
    // Luego verificamos si su rol es 'admin'
    if ($_SESSION['rol'] !== 'admin') {
        header("Location: index.php"); // Si no es admin, lo manda al inicio
        exit();
    }
}
?>