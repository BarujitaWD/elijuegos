<?php
// includes/header.php
require_once 'auth.php'; // Para usar la función estaLogueado()
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="assets/img/icon.png" />
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
</head>
<body>

<header class="headerStyle">
    <div class="menu">
        <a href="index.php">
            <img src="assets/img/logo-elijuegos-menu.png" class="elijuegosImg" alt="Logo ELIJUEGOS">
        </a>
    </div>

    <nav class="navMenu">
        <a href="noticias.php" class="linkHeader">Noticias</a>
        
        <?php if (estaLogueado()): ?>
            <a href="publicarPost.php" class="linkHeader0">Crear Post</a>
            
            <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                <a href="admin/index.php" class="linkHeader0" style="color: gold;">Panel Admin</a>
            <?php endif; ?>
            
            <a href="auth/logout.php" class="linkHeader1">Cerrar Sesión</a>
        <?php else: ?>
            <a href="login.php" class="linkHeader1">Iniciar Sesión</a>
            <a href="register.php" class="linkHeader1">Registrarse</a>
        <?php endif; ?>
    </nav>
</header>