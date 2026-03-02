<?php
// 1. Usamos el archivo de seguridad que ya tiene session_start()
require_once '../includes/auth.php'; 
// 2. Usamos la conexión centralizada
require_once '../config/db.php'; 

// Validar entrada
if (empty($_POST['nombre_usuario']) || empty($_POST['contraseña'])) {
    $_SESSION['status'] = "Por favor, completa todos los campos.";
    header("Location: ../login.php");
    exit;
}

$nombre_usuario = trim($_POST['nombre_usuario']);
$contrasena     = trim($_POST['contraseña']);

// Consulta segura usando la variable $conn que viene de db.php
$stmt = $conn->prepare("SELECT id_usuario, nomUsuario, passUsuario, rol FROM usuario WHERE nomUsuario = ?");
$stmt->bind_param("s", $nombre_usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Verificación de contraseña (asumiendo que usaste password_hash en el registro)
    if (password_verify($contrasena, $user['passUsuario'])) {
        // Guardamos los datos en la sesión
        $_SESSION['usuario']    = $user['nomUsuario'];
        $_SESSION['id_usuario'] = $user['id_usuario'];
        $_SESSION['rol']        = $user['rol'];
        $_SESSION['status']     = "¡Bienvenido de nuevo, " . $user['nomUsuario'] . "!";

        // Redirección inteligente
        if ($user['rol'] === 'admin') {
            header("Location: ../admin/index.php");
        } else {
            header("Location: ../index.php");
        }
        exit;
    }
}

// Si las credenciales fallan
$_SESSION['status'] = "Usuario o contraseña incorrectos.";
header("Location: ../login.php");
exit;

// El cierre de $stmt y $conn es opcional al final del script, pero buena práctica
$stmt->close();
$conn->close();