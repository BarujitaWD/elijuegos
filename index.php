<?php

require_once 'config/db.php';
require_once 'includes/auth.php';
require_once 'includes/header.php';

$sql_slider = "SELECT id_post, titulo, imagen FROM post WHERE verificado = 1 ORDER BY RAND() LIMIT 3";
$result_slider = $conn->query($sql_slider);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ELIJUEGOS | Inicio</title>   
    <link rel="stylesheet" href="assets/css/global.css">
    <link rel="stylesheet" href="assets/css/noticias.css">
    <link rel="stylesheet" href="assets/css/slider.css">
    <link rel="shortcut icon" href="assets/img/icon.png" />
</head>
<body>
<?php if (isset($_SESSION['status'])): ?>
    <div class="alert-case" style="padding: 15px; background: #d4edda; color: #155724; text-align: center;">
        <?= htmlspecialchars($_SESSION['status']) ?>
    </div>
    <?php unset($_SESSION['status']); ?>
<?php endif; ?>

<div class="slider-frame1">
    <ul>
        <?php if ($result_slider && $result_slider->num_rows > 0): ?>
            <?php while ($row = $result_slider->fetch_assoc()): ?>
                <li class="slide">
                    <a href="post.php?id=<?= (int)$row['id_post'] ?>" class="slide-link">
                        <img src="<?= htmlspecialchars($row['imagen']) ?>" alt="post">
                        <div class="titulo-slider"><?= htmlspecialchars($row['titulo']) ?></div>
                    </a>
                </li>
            <?php endwhile; ?>
        <?php else: ?>
            <li class="slide">
                <img src="assets/img/default.jpg" alt="No hay posts">
                <div class="titulo-slider">No hay publicaciones disponibles</div>
            </li>
        <?php endif; ?>
    </ul>
</div>

<div class="novedades">
    <h4 class="novedadesTxt">Noticias más recientes</h4>
    <div class="noticias-container">
        <?php
        $stmt = $conn->prepare("SELECT id_post, imagen, titulo, fecha, nomUsuario FROM post WHERE verificado = 1 ORDER BY fecha DESC LIMIT 5");
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado && $resultado->num_rows > 0):
            while ($row = $resultado->fetch_assoc()):
        ?>
                <div class="noticia">
                    <a href="post.php?id=<?= (int)$row['id_post'] ?>" class="link-publi">
                        <div class="publi-ini">
                            <img src="<?= htmlspecialchars($row['imagen']) ?>" class="imagen-publi" alt="imagen del post">
                            <div class="txt-publi">
                                <h4 class="titulo-publi"><?= htmlspecialchars($row['titulo']) ?></h4>
                                <p class="autor-publi">por: <?= htmlspecialchars($row['nomUsuario']) ?></p>
                                <p class="fecha-publi"><?= htmlspecialchars($row['fecha']) ?></p>
                            </div>
                        </div>
                    </a>
                </div>
        <?php
            endwhile;
        else:
            echo "<p style='color: white; text-align: center;'>No hay noticias nuevas.</p>";
        endif;
        $stmt->close();
        ?>
    </div>
</div>

<?php 

$conn->close(); 
?>
</body>
</html>
<?php require_once 'includes/footer.php'; ?>
