<?php
require_once '../includes/auth.php'; 
require_once '../config/db.php'; 


if ($_SERVER["REQUEST_METHOD"] == "POST" && 
    isset($_POST['titulo_publi'], $_POST['contenido_publi'], $_POST['imagen_publi'])) {

    
    if (!isset($_SESSION['id_usuario'])) {
        $_SESSION['status'] = "Debes iniciar sesión para publicar.";
        header("Location: ../InicioSesion.php");
        exit();
    }

    $titulo = trim($_POST['titulo_publi']);
    $contenido = $_POST['contenido_publi']; 
    $img = trim($_POST['imagen_publi']);
    $fecha = date("Y-m-d H:i:s"); 
    $id_usuario = $_SESSION['id_usuario'];
    $verificado = 0; 

    
    $sql = "INSERT INTO post (titulo, contenido, fecha, imagen, id_usuario, verificado) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        $_SESSION['status'] = "Error en la preparación del sistema.";
        header("Location: ../publicarPost.php");
        exit();
    }

   
    $stmt->bind_param("ssssii", $titulo, $contenido, $fecha, $img, $id_usuario, $verificado);

    if ($stmt->execute()) {
        $_SESSION['status'] = "¡Éxito! Tu publicación está pendiente de aprobación.";
        header("Location: ../index.php");
        exit();
    } else {
        $_SESSION['status'] = "Error al guardar en la base de datos.";
        header("Location: ../publicarPost.php");
        exit();
    }

    $stmt->close();
} else {
    $_SESSION['status'] = "Por favor, completa todos los campos del formulario.";
    header("Location: ../publicarPost.php");
    exit();
}

$conn->close();
?>