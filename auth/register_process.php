<?php
// 1. Cargamos seguridad y base de datos (subiendo un nivel con ../)
require_once '../includes/auth.php'; 
require_once '../config/db.php'; 

// Verificar que los datos lleguen por POST
if ($_SERVER["REQUEST_METHOD"] === "POST" && 
    isset($_POST['correo_usuario'], $_POST['nombre_usuario'], $_POST['contraseña'])) {

    // Sanitizar y limpiar espacios
    $correo   = filter_var(trim($_POST['correo_usuario']), FILTER_SANITIZE_EMAIL);
    $usuario  = trim($_POST['nombre_usuario']);
    $pass_raw = $_POST['contraseña'];

    // --- VALIDACIONES ---
    if (empty($correo) || empty($usuario) || empty($pass_raw)) {
        $_SESSION['status'] = "Todos los campos son obligatorios.";
        header("Location: ../register.php");
        exit;
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['status'] = "El correo no es válido.";
        header("Location: ../register.php");
        exit;
    }

    if (strlen($usuario) < 4 || strlen($usuario) > 10) {
        $_SESSION['status'] = "Usuario: entre 4 y 10 caracteres.";
        header("Location: ../register.php");
        exit;
    }

    if (strlen($pass_raw) != 8) {
        $_SESSION['status'] = "La contraseña debe tener 8 caracteres.";
        header("Location: ../register.php");
        exit;
    }

    // --- VERIFICAR SI YA EXISTE (nomUsuario o mailUsuario) ---
    $stmt_check = $conn->prepare("SELECT id_usuario FROM usuario WHERE nomUsuario = ? OR mailUsuario = ?");
    $stmt_check->bind_param("ss", $usuario, $correo);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        $_SESSION['status'] = "El usuario o correo ya existe.";
        $stmt_check->close();
        header("Location: ../register.php");
        exit;
    }
    $stmt_check->close();

    // --- ENCRIPTAR Y GUARDAR ---
    $password_segura = password_hash($pass_raw, PASSWORD_DEFAULT);

    // Nota: Asegúrate de que tu tabla tenga un valor por defecto para 'rol' (ej: 'user')
    $stmt_insert = $conn->prepare("INSERT INTO usuario (nomUsuario, passUsuario, mailUsuario) VALUES (?, ?, ?)");
    $stmt_insert->bind_param("sss", $usuario, $password_segura, $correo);

    if ($stmt_insert->execute()) {
        $_SESSION['status'] = "¡Registro exitoso! Ya puedes iniciar sesión.";
        header("Location: ../login.php");
    } else {
        $_SESSION['status'] = "Error interno. Intenta más tarde.";
        header("Location: ../register.php");
    }

    $stmt_insert->close();

} else {
    $_SESSION['status'] = "Acceso no permitido.";
    header("Location: ../register.php");
}

$conn->close();
exit;