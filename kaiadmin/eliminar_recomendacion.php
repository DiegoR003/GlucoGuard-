<?php
require_once('../php/conexion.php');

// Verificar si el ID de la recomendación está en la URL
if (isset($_GET['id'])) {
    $recomendacionId = $_GET['id'];

    // Conexión a la base de datos
    $conexion = new Conexion();
    $conn = $conexion->getConexion();

    // Verificar si la conexión es exitosa
    if ($conn) {
        // Consulta para eliminar la recomendación
        $sql = "DELETE FROM recomendacion WHERE id_recomendacion = ?";

        // Preparar la consulta
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("i", $recomendacionId); // El ID debe ser un número entero
            if ($stmt->execute()) {
                // Redirigir de nuevo a la página de recomendaciones después de eliminar
                header("Location: ./recomendations.php");
                exit();
            } else {
                echo "Error al eliminar la recomendación: " . $stmt->error;
            }
        } else {
            echo "Error al preparar la consulta: " . $conn->error;
        }
    } else {
        echo "Error de conexión a la base de datos: " . $conn->connect_error;
    }
} else {
    echo "ID de recomendación no especificado";
}
?>
