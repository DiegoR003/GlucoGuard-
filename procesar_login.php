<?php
require_once('php/conexion.php'); // Incluye el archivo de conexión

session_start(); // Inicia la sesión

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = $_POST['correo'];
    $clave = $_POST['clave'];

    // Crear instancia de conexión
    $conexionObj = new Conexion();
    $conn = $conexionObj->getConexion();

    // Consulta para verificar las credenciales, incluyendo el privilegio
    $sql = "SELECT id_usuario, nombre, apellido_p, clave, privilegio FROM usuario WHERE correo = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $usuario = $result->fetch_assoc();

            // Comparar la contraseña ingresada con la de la base de datos
            if ($clave === $usuario['clave']) {
                // Credenciales correctas: guardar datos en la sesión
                $_SESSION['id_usuario'] = $usuario['id_usuario'];
                $_SESSION['nombre'] = $usuario['nombre'];
                $_SESSION['apellido_p'] = $usuario['apellido_p'];
                $_SESSION['privilegio'] = $usuario['privilegio']; // Agrega el privilegio a la sesión

                // Redirigir al usuario al dashboard o página principal
                header("Location: index.php");
                exit();
            } else {
                // Contraseña incorrecta
                echo "<script>alert('Contraseña incorrecta.'); window.location.href='index.php';</script>";
            }
        } else {
            // Usuario no encontrado
            echo "<script>alert('El correo no está registrado.'); window.location.href='index.php';</script>";
        }

        $stmt->close();
    } else {
        echo "<script>alert('Error en la preparación de la consulta: " . $conn->error . "');</script>";
    }

    $conn->close();
} else {
    // Si no se accedió al archivo mediante POST
    header("Location: index.php");
    exit();
}
?>
