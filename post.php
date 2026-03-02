<?php
require_once 'includes/header.php'; // Aquí ya viene session_start() y la conexión $conn
require_once 'config/db.php'; 

// 1. Obtener y validar ID (Redundancia eliminada, orden lógico primero)
$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($post_id > 0) {
    // 2. Preparar consulta con nombres de columnas claros
    $stmt = $conn->prepare("SELECT titulo, contenido, imagen, fecha, nomUsuario FROM post WHERE id_post = ? AND verificado = 1");
    $stmt->bind_param("i", $post_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($post = $result->fetch_assoc()): ?>
        <head>
            <link rel="stylesheet" href="assets/css/postStyle.css">
        </head>
        <main>
            <article class="box">
                <header class="post-header">
                    <h1 class="titulo-publi"><?= htmlspecialchars($post['titulo']) ?></h1>
                    <div class="meta-data">
                        <span class="autor-publi">Por: <?= htmlspecialchars($post['nomUsuario']) ?></span>
                        <span class="fecha-publi"><?= date("d/m/Y", strtotime($post['fecha'])) ?></span>
                    </div>
                </header>

                <div class="img-container">
                    <img src="<?= htmlspecialchars($post['imagen']) ?>" class="imagen-publi" alt="<?= htmlspecialchars($post['titulo']) ?>">
                </div>

                <div class="descripcion-publi">
                    <?= $post['contenido'] ?> 
                </div>
            </article>
        </main>
    <?php else: ?>
        <main>
            <p class="alert-case">La noticia no existe o aún no ha sido aprobada.</p>
        </main>
    <?php endif;
    $stmt->close();
} else {
    header("Location: index.php");
    exit();
}

require_once 'includes/footer.php'; 
?>