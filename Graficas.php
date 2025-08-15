<?php
// Verifica si la sesión ya está iniciada
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
require_once('php/conexion.php');
$conexion = new Conexion();
$conn = $conexion->getConexion();
// Verifica si el usuario está logueado
if (!isset($_SESSION['id_usuario'])) {
  // Si no está logueado, redirige a la página de inicio de sesión
  header('Location: login.php');
  exit();
}
$id_usuario = $_SESSION['id_usuario'];
// Comprobar si se ha pasado una fecha (en caso contrario, se tomará la fecha actual)
$fechaSeleccionada = isset($_GET['fecha']) ? $_GET['fecha'] : date('Y-m-d');
// Consultar los datos históricos para la fecha seleccionada
$query_historico = "SELECT fecha_hora, med_glucosa 
                    FROM medicion_glucosa 
                    WHERE id_usuario = ? 
                    AND DATE(fecha_hora) = ? 
                    ORDER BY fecha_hora ASC";
$stmt_historico = $conn->prepare($query_historico);
$stmt_historico->bind_param("is", $id_usuario, $fechaSeleccionada);
$stmt_historico->execute();
$result_historico = $stmt_historico->get_result();
$fechas_historico = [];
$glucosa_historico = [];
while ($row = $result_historico->fetch_assoc()) {
  $fechas_historico[] = date('H:i:s', strtotime($row['fecha_hora'])); // Hora formateada
  $glucosa_historico[] = $row['med_glucosa'];
}
$stmt_historico->close();
// Consultar los datos del día actual (si no se ha seleccionado fecha, es la fecha actual)
$query_dia = "SELECT fecha_hora, med_glucosa 
              FROM medicion_glucosa 
              WHERE id_usuario = ? 
              AND DATE(fecha_hora) = CURDATE() 
              ORDER BY fecha_hora ASC";
$stmt_dia = $conn->prepare($query_dia);
$stmt_dia->bind_param("i", $id_usuario);
$stmt_dia->execute();
$result_dia = $stmt_dia->get_result();
$fechas_dia = [];
$glucosa_dia = [];
while ($row = $result_dia->fetch_assoc()) {
  $fechas_dia[] = date('H:i:s', strtotime($row['fecha_hora'])); // Hora formateada
  $glucosa_dia[] = $row['med_glucosa'];
}
$stmt_dia->close();
// Cerrar la conexión
$conn->close();

// Siempre devolver un JSON con datos, incluso si están vacíos
echo json_encode([
  'success' => true,
  'fechas' => $fechas_historico,
  'glucosa' => $glucosa_historico,
  'mensaje' => empty($fechas_historico) ? "No hay datos disponibles para la fecha seleccionada." : null
]);