<?php
require_once('php/conexion.php');

// Conexión a la base de datos
$conexion = new Conexion();
$conn = $conexion->getConexion();
$id_usuario = $_SESSION['id_usuario'];
$fecha_seleccionada = $_GET['fecha'];  // Obtener la fecha seleccionada

// Consultar los datos históricos para la fecha seleccionada
$query_historico = "SELECT fecha_hora, med_glucosa 
                    FROM medicion_glucosa 
                    WHERE id_usuario = ? 
                    AND DATE(fecha_hora) = ? 
                    ORDER BY fecha_hora ASC";
$stmt_historico = $conn->prepare($query_historico);
$stmt_historico->bind_param("is", $id_usuario, $fecha_seleccionada);
$stmt_historico->execute();
$result_historico = $stmt_historico->get_result();

$fechas_historico = [];
$glucosa_historico = [];
while ($row = $result_historico->fetch_assoc()) {
    $fechas_historico[] = date('H:i:s', strtotime($row['fecha_hora']));
    $glucosa_historico[] = $row['med_glucosa'];
}
$stmt_historico->close();

// Cerrar la conexión
$conn->close();

// Devolver los datos en formato JSON
echo json_encode([
    'fechasHistorico' => $fechas_historico,
    'glucosaHistorico' => $glucosa_historico
]);
?>
