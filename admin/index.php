<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../icon.png" />
    <link rel="stylesheet" href="../assets/css/adminStyle.css">
    <title>Panel de Administración - Elijuegos</title>
</head>
<body>
    <header class="header">
        <a href="../index.php">
            <img src="../assets/img/logo-elijuegos-menu.png" alt="Elijuegos Logo">
        </a>
        <a class="logout" href="../auth/logout.php">Cerrar Sesión</a>
    </header>
    <main class="content">
        <h2>Gestión de Tablas</h2>
        <div class="options">
            <a href="publicaciones.php" class="option">Publicaciones</a>
            <a href="usuarios.php" class="option">Usuarios</a>
        </div>
    </main>
</body>
</html>