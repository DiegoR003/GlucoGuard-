<?php
require_once('../php/conexion.php');
$conexion = new Conexion();


// Verificar si la solicitud es POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['addName'];
    $paternal = $_POST['addPaternal'];
    $maternal = $_POST['addPaternal'];
    $birthDate = $_POST['addBirthDate'];
    $email = $_POST['addEmail'];
    $password = $_POST['addPassword'];

    // Consulta SQL para insertar el usuario
    $sql = "INSERT INTO usuario (nombre, apellido_p, apellido_m, fecha_nacimiento, correo, clave, privilegio)
            VALUES ('$name', '$paternal', '$maternal', '$birthDate', '$email', '$password', 1)";

    if ($conexion->query($sql) === TRUE) {
        // Redireccionar de vuelta a la página de usuarios
        header("Location: ./users.php");
        exit();
    } else {
        echo "Error al agregar el usuario: ";
    }
} else {
    echo "Método de solicitud no permitido.";
}
?>