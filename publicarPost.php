<?php 
require_once 'includes/header.php'; // Trae sesión, nav y global.css
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet" />
<link rel="stylesheet" href="assets/css/formularios.css">

<style>
    /* Ajustes para que Summernote se vea bien en tema oscuro */
    .note-editor.note-frame { background-color: #1e1e1e; color: white; border: 1px solid #444; }
    .note-editable { background-color: #2a2a2a; color: white; min-height: 250px; }
    .contador { font-size: 12px; text-align: right; color: #aaaebc; margin-bottom: 10px; }
    .excedido { color: #f44336; font-weight: bold; }
    .form-container { max-width: 800px; } /* Más ancho para el editor */
</style>

<main>
    <div class="login-container">
        <h2>Crear Publicación</h2>
        
        <?php if (isset($_SESSION['status'])): ?>
            <div class="alert-case">
                <?= htmlspecialchars($_SESSION['status']) ?>
            </div>
            <?php unset($_SESSION['status']); ?>
        <?php endif; ?>

        <form action="auth/crearPublicacion.php" method="post" onsubmit="return validarFormulario()">
            <label for="titulo">Título:</label>
            <input type="text" id="titulo" name="titulo_publi" maxlength="1000" oninput="actualizarConteoTitulo()" required placeholder="Ingrese un título" />
            <div class="contador" id="contadorTitulo">0 / 1000</div>

            <label for="contenido">Contenido:</label>
            <textarea id="contenido" name="contenido_publi"></textarea>
            <div class="contador" id="contadorContenido">0 / 9000</div>

            <label for="imagen">Imagen (URL):</label>
            <input type="url" id="imagen" name="imagen_publi" required placeholder="https://ejemplo.com/imagen.jpg" />

            <input type="submit" class="inisec" value="Publicar" />
        </form>
        <a href="index.php" class="back-button" style="display: block; margin-top: 15px; color: #ccc; text-decoration: none;">Volver al Inicio</a>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

<script>
    $(document).ready(function () {
        $('#contenido').summernote({
            height: 300,
            placeholder: 'Escribe tu contenido aquí...',
            callbacks: {
                onChange: function (contents, $editable) {
                    actualizarConteoContenido();
                }
            }
        });
        actualizarConteoTitulo();
    });

    function actualizarConteoTitulo() {
        const input = document.getElementById('titulo');
        const contador = document.getElementById('contadorTitulo');
        const largo = input.value.length;
        contador.textContent = `${largo} / 1000`;
        contador.classList.toggle('excedido', largo > 1000);
    }

    function actualizarConteoContenido() {
        const textoHTML = $('#contenido').summernote('code');
        const textoPlano = textoHTML.replace(/<\/?[^>]+(>|$)/g, '').trim();
        const contador = document.getElementById('contadorContenido');
        const largo = textoPlano.length;
        contador.textContent = `${largo} / 9000`;
        contador.classList.toggle('excedido', largo > 9000);
    }

    function validarFormulario() {
        const titulo = document.getElementById('titulo').value.trim();
        const contenidoHTML = $('#contenido').summernote('code');
        const contenidoPlano = contenidoHTML.replace(/<\/?[^>]+(>|$)/g, '').trim();

        if (titulo.length === 0 || contenidoPlano.length === 0) {
            alert('Por favor, completa el título y el contenido.');
            return false;
        }
        if (largo > 9000) {
            alert('El contenido es demasiado largo.');
            return false;
        }
        return true;
    }
</script>

<?php require_once 'includes/footer.php'; ?>