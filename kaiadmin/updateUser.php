<?php

require_once('../php/conexion.php');
$conexion = new Conexion();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
// Obtener los datos del formulario
$userId = $_POST['userId'];
$name = $_POST['name'];
$paternal = $_POST['paternal'];
$maternal = $_POST['maternal'];
$birthDate = $_POST['birthDate'];
$privilege = $_POST['privilege'];
$email = $_POST['email'];
$password = $_POST['password'];

    if (!$password) {
        // Actualizar los datos en la base de datos
        $sql = "UPDATE usuario SET 
    nombre='$name', 
    apellido_p='$paternal', 
    apellido_m='$maternal', 
    fecha_nacimiento='$birthDate', 
    privilegio='$privilege', 
    correo='$email'
    WHERE id_usuario=$userId";

        if ($conexion->query($sql) === TRUE) {
            header("Location: ./users.php");
            exit();
        } else {
            echo "Error al actualizar el usuario: ";
        }

    } else {
        // Actualizar los datos en la base de datos
        $sql = "UPDATE usuario SET 
    nombre='$name', 
    apellido_p='$paternal', 
    apellido_m='$maternal', 
    fecha_nacimiento='$birthDate', 
    privilegio='$privilege', 
    correo='$email', 
    clave='$password'
    WHERE id_usuario=$userId";

        if ($conexion->query($sql) === TRUE) {
            header("Location: ./users.php");
            exit();
        } else {
            echo "Error al actualizar el usuario: ";
        }
    }
}