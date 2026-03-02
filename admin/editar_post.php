<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

require_once '../config/db.php';

if (isset($_GET['id_post'])) {
    $id_post = (int)$_GET['id_post'];

    $stmt = $conn->prepare("SELECT titulo, contenido, nomUsuario, fecha, imagen, id_usuario FROM post WHERE id_post = ?");
    $stmt->bind_param("i", $id_post);
    $stmt->execute();
    $result = $stmt->get_result();
    $post = $result->fetch_assoc();
    $stmt->close();

    if (!$post) {
        header("Location: publicaciones.php");
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_post'])) {
        $titulo = $_POST['titulo'];
        $contenido = $_POST['contenido'];
        $nomUsuario = $_POST['nomUsuario'];
        $fecha = $_POST['fecha'];
        $imagen = $_POST['imagen'];
        $id_usuario = (int)$_POST['id_usuario'];

        $stmt = $conn->prepare("UPDATE post SET titulo = ?, contenido = ?, nomUsuario = ?, fecha = ?, imagen = ?, id_usuario = ? WHERE id_post = ?");
        $stmt->bind_param("sssssii", $titulo, $contenido, $nomUsuario, $fecha, $imagen, $id_usuario, $id_post);
        $stmt->execute();
        $stmt->close();

        header("Location: publicaciones.php");
        exit();
    }
} else {
    header("Location: publicaciones.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Publicación - Elijuegos</title>
    <link rel="stylesheet" href="../assets/css/adminStyle.css">
    <link rel="stylesheet" href="../assets/css/formularios.css">
</head>
<body class="admin-body">
    <header class="header">
        <a href="index.php"><img src="../assets/img/logo-elijuegos-menu.png" alt="Logo"></a>
        <a class="logout" href="publicaciones.php">Volver</a>
    </header>

    <main class="content">
        <div class="form-container">
            <h2>Editar Publicación</h2>
            <form method="POST" class="admin-form">
                <label>Título</label>
                <input type="text" name="titulo" value="<?= htmlspecialchars($post['titulo']) ?>" required>
                
                <label>Contenido</label>
                <textarea name="contenido" rows="10" required><?= htmlspecialchars($post['contenido']) ?></textarea>
                
                <label>Autor (Nombre)</label>
                <input type="text" name="nomUsuario" value="<?= htmlspecialchars($post['nomUsuario']) ?>" required>
                
                <label>Fecha</label>
                <input type="date" name="fecha" value="<?= htmlspecialchars($post['fecha']) ?>" required>
                
                <label>URL Imagen</label>
                <input type="text" name="imagen" value="<?= htmlspecialchars($post['imagen']) ?>" required>
                
                <label>ID de Usuario Propietario</label>
                <input type="number" name="id_usuario" value="<?= htmlspecialchars($post['id_usuario']) ?>" required>
                
                <button type="submit" name="update_post" class="btn-save">Guardar Cambios</button>
            </form>
        </div>
    </main>
</body>
</html>
<?php $conn->close(); ?>