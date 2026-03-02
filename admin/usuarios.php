<?php
session_start();


if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
require_once '../config/db.php';

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
   
    if ($id !== $_SESSION['id_usuario']) {
        $stmt = $conn->prepare("DELETE FROM usuario WHERE id_usuario = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: usuarios.php");
    exit();
}


$result = $conn->query("SELECT id_usuario, nomUsuario, mailUsuario, rol FROM usuario ORDER BY id_usuario DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión de Usuarios - Elijuegos</title>
    <link rel="stylesheet" href="../assets/css/adminStyle.css">
    <script>
        function confirmDeletion(id) {
            if (confirm("¿Estás seguro de eliminar este usuario?")) {
                window.location.href = "usuarios.php?delete=" + id;
            }
        }
    </script>
</head>
<body>
    <header class="header">
        <a href="index.php">
            <img src="../assets/img/logo-elijuegos-menu.png" alt="Elijuegos Logo">
        </a>
        <nav>
            <a href="index.php" class="nav-link" style="color:white; margin-right:20px; text-decoration:none;">Volver al Panel</a>
            <a class="logout" href="../auth/logout.php">Cerrar Sesión</a>
        </nav>
    </header>

    <main class="content">
        <h2>Usuarios Registrados</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre de Usuario</th>
                    <th>Correo Electrónico</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= (int)$row['id_usuario'] ?></td>
                    <td><?= htmlspecialchars($row['nomUsuario']) ?></td>
                    <td><?= htmlspecialchars($row['mailUsuario']) ?></td>
                    <td>
                        <span class="badge <?= $row['rol'] === 'admin' ? 'badge-admin' : 'badge-user' ?>">
                            <?= htmlspecialchars($row['rol']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="editar_user.php?id_usuario=<?= $row['id_usuario'] ?>" class="btn-edit">Editar</a>
                        <?php if ($row['id_usuario'] != $_SESSION['id_usuario']): ?>
                            <button onclick="confirmDeletion(<?= $row['id_usuario'] ?>);" class="btn-delete">Eliminar</button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
<?php $conn->close(); ?>