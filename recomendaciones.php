<?php
// Crear una instancia de la clase Conexion
$conexion = new Conexion();

// Obtener la conexión
$conn = $conexion->getConexion();

// Consulta a la base de datos para obtener las recomendaciones (con su título)
$sql = "SELECT titulo, recomendacion FROM recomendacion WHERE recomendacion IS NOT NULL LIMIT 100"; // Ajusta el límite según lo necesites
$result = $conn->query($sql);

// Verificar si hay datos
if ($result->num_rows > 0) {
    // Mostrar las recomendaciones de la base de datos
    while ($row = $result->fetch_assoc()) {
        $titulo = $row['titulo'] ?? 'Sin título'; // Si no hay título, poner uno predeterminado
        $contenido = $row['recomendacion'] ?? 'Sin información disponible';
        echo "
        <div class='faq-item'>
            <h3>" . htmlspecialchars($titulo) . "</h3> <!-- Mostrar el título de la recomendación -->
            <div class='faq-content'>
                <p>" . htmlspecialchars($contenido) . "</p>
            </div>
            <i class='faq-toggle bi bi-chevron-right'></i>
        </div>";
    }
} else {
    echo "<p>No hay recomendaciones disponibles en este momento.</p>";
}

// Cerrar la conexión
$conn->close();
?>
