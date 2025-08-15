<?php
// Incluye el archivo de conexión a la base de datos
require_once('../php/conexion.php');

// Verifica si se recibió la solicitud con el método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recupera los datos del formulario enviados por AJAX
    $titulo = isset($_POST['titulo']) ? $_POST['titulo'] : '';
    $recomendacion = isset($_POST['recomendacion']) ? $_POST['recomendacion'] : '';
    $fecha_hora_rec = isset($_POST['fecha_publicacion']) ? $_POST['fecha_publicacion'] : ''; // Cambiado a 'fecha_hora_rec'

    // Valida que los campos no estén vacíos
    if (empty($titulo) || empty($recomendacion) || empty($fecha_hora_rec)) { // Usamos 'fecha_hora_rec'
        echo json_encode(['status' => 'error', 'message' => 'Todos los campos son obligatorios.']);
        exit;
    }

    // Sanitiza los datos para evitar inyecciones XSS
    $titulo = htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8');
    $recomendacion = htmlspecialchars($recomendacion, ENT_QUOTES, 'UTF-8');
    $fecha_hora_rec = htmlspecialchars($fecha_hora_rec, ENT_QUOTES, 'UTF-8'); // Usamos 'fecha_hora_rec'

    // Crea una instancia de la clase Conexion
    $conexion = new Conexion();

    // Prepara la consulta SQL para insertar los datos en la tabla 'recomendacion'
    $query = "INSERT INTO recomendacion (titulo, recomendacion, fecha_hora_rec) VALUES (?, ?, ?)"; // Cambiado a 'fecha_hora_rec'

    // Prepara la sentencia SQL
    if ($stmt = $conexion->getConexion()->prepare($query)) {
        // Enlaza los parámetros de la consulta
        $stmt->bind_param('sss', $titulo, $recomendacion, $fecha_hora_rec); // Usamos 'fecha_hora_rec'

        // Ejecuta la consulta
        if ($stmt->execute()) {
            // Si la inserción fue exitosa, devuelve un mensaje de éxito
            echo json_encode(['status' => 'success']);
        } else {
            // Si ocurre un error en la inserción
            echo json_encode(['status' => 'error', 'message' => 'Error al insertar la recomendación en la base de datos.']);
        }

        // Cierra la declaración
        $stmt->close();
    } else {
        // Si la preparación de la consulta falla
        echo json_encode(['status' => 'error', 'message' => 'Error al preparar la consulta SQL.']);
    }

    // Cierra la conexión
    $conexion->getConexion()->close();
}
?>
