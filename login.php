<?php 
require_once 'includes/header.php'; // Esto ya trae session_start, el Nav y el CSS Global
?>

<link rel="stylesheet" href="assets/css/formularios.css">

<div class="login-container">
    <h2>Iniciar Sesión</h2>

    <?php if (isset($_SESSION['status'])): ?>
        <div class="alert-case">
            <?= htmlspecialchars($_SESSION['status']) ?>
        </div>
        <?php unset($_SESSION['status']); ?>
    <?php endif; ?>

    <form  method="post" action="auth/login_process.php" autocomplete="off">
        <label for="nombre_usuario">Nombre de Usuario:</label>
        <input type="text" id="nombre_usuario" name="nombre_usuario" minlength="4" maxlength="10" required>

        <label for="contraseña">Contraseña:</label>
        <div class="password-container" style="position: relative;">
            <input type="password" id="contraseña" name="contraseña" maxlength="8" required>
            <button type="button" class="toggle-password" onclick="togglePassword()" 
                    style="position: absolute; right: 10px; top: 15px; background: none; border: none; cursor: pointer;">
                👁️
            </button>
        </div>

        <button type="submit" class="inisec">Iniciar Sesión</button>
        <a href="register.php" class="reg" style="display: block; margin-top: 15px; color: #ccc; text-decoration: none;">
            ¿No tienes cuenta? Regístrate
        </a>
    </form>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById("contraseña");
        input.type = input.type === "password" ? "text" : "password";
    }
</script>

<?php //require_once 'includes/footer.php'; ?>
