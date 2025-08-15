<?php

require_once('php/conexion.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $correo = $_POST['email'];
    $clave = $_POST['password'];

    // Conexión a la base de datos
    $conexion = new Conexion();
    $conn = $conexion->getConexion();

    // Consulta para buscar el usuario por correo
    $sql = "SELECT id_usuario, nombre, apellido_p, apellido_m, correo, clave, privilegio FROM usuario WHERE correo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $result = $stmt->get_result();
    $usuario = $result->fetch_assoc();

    // Verificar si se encontró el usuario
    if ($usuario && password_verify($clave, $usuario['clave'])) {
        // Iniciar sesión
        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['apellido_p'] = $usuario['apellido_p'];
        $_SESSION['apellido_m'] = $usuario['apellido_m'];
        $_SESSION['correo'] = $usuario['correo'];
        $_SESSION['privilegio'] = $usuario['privilegio'];

        // Redirigir al index
        header("Location: ../index.php");
        exit();
    } else {
        // Mensaje de error si las credenciales no coinciden
        echo "<script>alert('Correo o contraseña incorrectos.'); window.location.href = '../index.php';</script>";
    }
}
?>
<?php
// Procesar el inicio de sesión si es necesario
?>
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="loginModalLabel">Iniciar Sesión</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form action="procesar_login.php" method="POST">
          <!-- Campo de correo -->
          <div class="mb-3">
            <label for="correo" class="form-label">Correo Electrónico</label>
            <input type="email" class="form-control" id="correo" name="correo" placeholder="Ingresa tu correo" required>
          </div>
          <!-- Campo de clave -->
          <div class="mb-3">
            <label for="clave" class="form-label">Contraseña</label>
            <input type="password" class="form-control" id="clave" name="clave" placeholder="Ingresa tu contraseña" required>
          </div>
          <!-- Botón de inicio de sesión -->
          <div class="d-grid">
            <button type="submit" class="btn btn-primary">Iniciar Sesión</button>
          </div>
        </form>
        <p class="text-center mt-3">
          ¿No tienes una cuenta? 
          <a href="#" class="text-primary" data-bs-target="#registerModal" data-bs-toggle="modal" data-bs-dismiss="modal">Regístrate aquí</a>
        </p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal de Registro -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="registerModalLabel">Registro de Usuario</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
      <div class="modal-body">
        <form action="registro.php" method="POST">
          <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required>
          </div>
          <div class="mb-3">
            <label for="apellido_p" class="form-label">Apellido Paterno</label>
            <input type="text" class="form-control" id="apellido_p" name="apellido_p" required>
          </div>
          <div class="mb-3">
            <label for="apellido_m" class="form-label">Apellido Materno</label>
            <input type="text" class="form-control" id="apellido_m" name="apellido_m">
          </div>
          <div class="mb-3">
            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
            <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>
          </div>
          <div class="mb-3">
            <label for="correo" class="form-label">Correo Electrónico</label>
            <input type="email" class="form-control" id="correo" name="correo" required>
          </div>
          <div class="mb-3">
            <label for="clave" class="form-label">Contraseña</label>
            <input type="password" class="form-control" id="clave" name="clave" required>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary w-100">Registrarse</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
    
    var modals = document.querySelectorAll('.modal');
    modals.forEach(function(modal) {
        modal.addEventListener('hidden.bs.modal', function () {
            var backdrop = document.querySelector('.modal-backdrop');
            if (backdrop) {
                backdrop.remove();
            }
        });
    });
</script>