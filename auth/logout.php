<?php 
// Iniciar la sesión
session_start();

// Destruir todas las variables de sesión
session_unset();

// Destruir la sesión
session_destroy();

// Redirigir al usuario de vuelta a la página principal
header("Location: /elijuegos/index.php");
exit;
?>
