<?php
// 1. Cargamos configuración y seguridad
require_once 'config/db.php';
require_once 'includes/header.php'; // Esto ya trae session_start, el nav y global.css

// 2. Obtener todos los posts verificados usando la conexión centralizada $conn
$sql = "SELECT * FROM post WHERE verificado = 1 ORDER BY fecha DESC";
$result = $conn->query($sql);
?>

<link rel="stylesheet" href="assets/css/noticias.css">

<main class="novedades" style="margin-top: 20px;">
    <?php if ($result && $result->num_rows > 0): ?>
        <div class="noticias-grid">
            <?php while ($row = $result->fetch_assoc()): ?>
                <?php
                    $id     = (int)$row['id_post'];
                    $img    = htmlspecialchars($row['imagen']);
                    $titulo = htmlspecialchars($row['titulo']);
                    $fecha  = htmlspecialchars($row['fecha']);
                    $autor  = htmlspecialchars($row['nomUsuario']);
                ?>
                <article class="noticia-item">
                    <a href="post.php?id=<?= $id ?>" class="link-publi">
                        <div class="publi-ini">
                            <img src="<?= $img ?>" class="imagen-publi" alt="Imagen del post">
                            <div class="txt-publi">
                                <h4 class="titulo-publi"><?= $titulo ?></h4>
                                <p class="autor-publi">por: <strong><?= $autor ?></strong></p>
                                <p class="fecha-publi"><?= $fecha ?></p>
                            </div>
                        </div>
                    </a>
                </article>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p style="text-align: center; color: white; padding: 50px;">No hay publicaciones disponibles en este momento.</p>
    <?php endif; ?>
</main>

<?php 
// 3. Incluimos el footer y cerramos conexión
//require_once 'includes/footer.php'; 
$conn->close();
?>