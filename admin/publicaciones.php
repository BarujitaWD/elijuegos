<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

require_once '../config/db.php';

// Eliminar post
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM post WHERE id_post = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: publicaciones.php");
    exit();
}

// Aprobar post
if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $stmt = $conn->prepare("UPDATE post SET verificado = 1 WHERE id_post = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: publicaciones.php");
    exit();
}

$result = $conn->query("SELECT * FROM post ORDER BY fecha DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Gestión de Publicaciones - Elijuegos</title>
    <link rel="stylesheet" href="../assets/css/adminStyle.css">
    <script>
        function confirmDeletion(id) {
            if (confirm("¿Estás seguro de borrar esta publicación?")) {
                window.location.href = "publicaciones.php?delete=" + id;
            }
        }
        function confirmApproval(id) {
            if (confirm("¿Estás seguro de aprobar esta publicación?")) {
                window.location.href = "publicaciones.php?approve=" + id;
            }
        }
    </script>
</head>
<body>
    <header class="header">
        <a href="index.php">
            <img src="../assets/img/logo-elijuegos-menu.png" alt="Elijuegos Logo" />
        </a>
        <nav>
            <a href="index.php" class="nav-link">Volver al Panel</a>
            <a href="../auth/logout.php" class="logout">Cerrar Sesión</a>
        </nav>
    </header>

    <main class="content">
        <h2>Gestión de Publicaciones</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Usuario</th>
                    <th>Fecha</th>
                    <th>Imagen</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= (int)$row['id_post']; ?></td>
                    <td><?= htmlspecialchars($row['titulo']); ?></td>
                    <td><?= htmlspecialchars($row['nomUsuario']); ?></td>
                    <td><?= htmlspecialchars($row['fecha']); ?></td>
                    <td>
                        <?php if (!empty($row['imagen'])): ?>
                            <img src="<?= htmlspecialchars($row['imagen']); ?>" alt="Imagen" class="post-img" />
                        <?php else: ?>
                            <span>Sin imagen</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $row['verificado'] ? '✅ Verificado' : '❌ Pendiente'; ?></td>
                    <td>
                        <?php if (!$row['verificado']): ?>
                            <button onclick="confirmApproval(<?= (int)$row['id_post']; ?>)" class="btn-approve">Aprobar</button>
                        <?php endif; ?>
                        <a href="editar_post.php?id_post=<?= (int)$row['id_post']; ?>" class="btn-edit">Editar</a>
                        <button onclick="confirmDeletion(<?= (int)$row['id_post']; ?>)" class="btn-delete">Eliminar</button>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
<?php $conn->close(); ?>