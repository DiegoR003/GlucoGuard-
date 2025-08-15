<?php
require_once('../php/conexion.php');

// Verificar si el ID del usuario está en la URL
if (isset($_GET['id'])) {
    $userId = $_GET['id'];

    // Conexión a la base de datos
    $conexion = new Conexion();
    $conn = $conexion->getConexion();

    // Consulta para eliminar al usuario
    $sql = "DELETE FROM usuario WHERE id_usuario = ?";

    // Preparar la consulta
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $userId); // El ID debe ser un número entero
        if ($stmt->execute()) {
            // Redirigir de nuevo a la página de usuarios después de eliminar
            header("Location: ./users.php");
            exit();
        } else {
            echo "Error al eliminar el usuario";
        }
    } else {
        echo "Error al preparar la consulta";
    }
} else {
    echo "ID de usuario no especificado";
}
?>
