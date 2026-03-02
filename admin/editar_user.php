<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

require_once '../config/db.php';

if (isset($_GET['id_usuario'])) {
    $id_usuario = intval($_GET['id_usuario']);

    $stmt = $conn->prepare("SELECT nomUsuario, passUsuario, mailUsuario, rol FROM usuario WHERE id_usuario = ?");
    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if (!$user) {
        header("Location: usuarios.php");
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_user'])) {
        $nomUsuario = trim($_POST['nomUsuario']);
        $passUsuario = trim($_POST['passUsuario']);
        $mailUsuario = trim($_POST['mailUsuario']);
        $rol = trim($_POST['rolUsuario']);

        $stmt = $conn->prepare("UPDATE usuario SET nomUsuario = ?, passUsuario = ?, mailUsuario = ?, rol = ? WHERE id_usuario = ?");
        $stmt->bind_param("ssssi", $nomUsuario, $passUsuario, $mailUsuario, $rol, $id_usuario);
        $stmt->execute();
        $stmt->close();

        // CORRECCIÓN: Tu archivo se llama usuarios.php según la imagen
        header("Location: usuarios.php");
        exit();
    }
} else {
    header("Location: usuarios.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario - Elijuegos</title>
    <link rel="stylesheet" href="../assets/css/adminStyle.css">
    <link rel="stylesheet" href="../assets/css/formularios.css">
</head>
<body class="admin-body">
    <header class="header">
        <a href="index.php"><img src="../assets/img/logo-elijuegos-menu.png" alt="Logo"></a>
        <a class="logout" href="usuarios.php">Volver</a>
    </header>

    <main class="content">
        <div class="form-container">
            <h2>Editar Usuario</h2>
            <form action="editar_user.php?id_usuario=<?= $id_usuario ?>" method="POST" class="admin-form">
                <label>Nombre de Usuario</label>
                <input type="text" name="nomUsuario" value="<?= htmlspecialchars($user['nomUsuario']) ?>" required>

                <label>Correo Electrónico</label>
                <input type="email" name="mailUsuario" value="<?= htmlspecialchars($user['mailUsuario']) ?>" required>

                <label>Rol (admin/user)</label>
                <input type="text" name="rolUsuario" value="<?= htmlspecialchars($user['rol']) ?>" required>

                <button type="submit" name="update_user" class="btn-save">Actualizar Usuario</button>
            </form>
        </div>
    </main>
</body>
</html>