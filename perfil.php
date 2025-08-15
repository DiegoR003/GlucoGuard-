<?php

require_once('php/conexion.php'); 

$conexion = new Conexion();
$conn = $conexion->getConexion();

// Si la sesión está iniciada, obtén el ID del usuario; de lo contrario, define valores predeterminados

$usuario_id = isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : null;

if ($usuario_id) {
    // Consulta a la tabla usuario solo si hay un usuario autenticado
    $sql = "SELECT nombre, apellido_p, apellido_m, correo, fecha_nacimiento FROM usuario WHERE id_usuario = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error al preparar la consulta: " . $conn->error);
    }

    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $usuario = $result->fetch_assoc();
} else {
    // Valores predeterminados si no hay sesión
    $usuario = [
        'nombre' => 'Invitado',
        'apellido_p' => '',
        'apellido_m' => '',
        'correo' => 'No disponible',
        'fecha_nacimiento' => 'No disponible',
    ];
}
?>
<!-- Modal de perfil -->
<div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="profileModalLabel">Perfil del Usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <!-- Información del usuario -->
        <p><strong>Nombre:</strong> <?php echo htmlspecialchars($usuario['nombre']); ?> <?php echo htmlspecialchars($usuario['apellido_p']); ?> <?php echo htmlspecialchars($usuario['apellido_m']); ?></p>
        <p><strong>Correo Electrónico:</strong> <?php echo htmlspecialchars($usuario['correo']); ?></p>
        <p><strong>Fecha de Nacimiento:</strong> <?php echo htmlspecialchars($usuario['fecha_nacimiento']); ?></p>
      </div>
      
      <?php if ($usuario_id): ?>
        <a href="logout.php" class="btn btn-outline-danger w-100 mb-3">Cerrar Sesión</a>
      <?php endif; ?>
    </div>
  </div>
</div>
