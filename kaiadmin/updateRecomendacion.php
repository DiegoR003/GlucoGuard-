<?php
// process_edit_recommendation.php
require_once('../php/conexion.php');
session_start();

// Check if user is logged in
if (!isset($_SESSION['id_usuario'])) {
    // Redirect to login page if not logged in
    header("Location: ../login.php");
    exit();
}

// Validate form submission
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Redirect if not a POST request
    header("Location: recomendations.php");
    exit();
}

// Validate input fields
$idRecomendacion = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$nuevoTitulo = trim(filter_input(INPUT_POST, 'titulo', FILTER_SANITIZE_STRING));
$nuevaRecomendacion = trim(filter_input(INPUT_POST, 'recomendacion', FILTER_SANITIZE_STRING));

// Check for empty or invalid inputs
if ($idRecomendacion === false || empty($nuevoTitulo) || empty($nuevaRecomendacion)) {
    // Set error message in session
    $_SESSION['error_message'] = "Todos los campos son obligatorios y deben ser válidos.";
    header("Location: editRecommendation.php?id=" . $idRecomendacion);
    exit();
}

// Establish database connection
$conexion = new Conexion();
$conn = $conexion->getConexion();

try {
    // Prepare SQL statement to update recommendation
    $query = "UPDATE recomendacion SET titulo = ?, recomendacion = ? WHERE id_recomendacion = ?";
    $stmt = $conn->prepare($query);
    
    // Bind parameters
    $stmt->bind_param("ssi", $nuevoTitulo, $nuevaRecomendacion, $idRecomendacion);

    // Execute the update
    if ($stmt->execute()) {
        // Check if any row was actually updated
        if ($stmt->affected_rows > 0) {
            // Set success message in session
            $_SESSION['success_message'] = "Recomendación actualizada exitosamente.";
        } else {
            // No rows updated (possibly invalid ID)
            $_SESSION['error_message'] = "No se encontró la recomendación para actualizar.";
        }
    } else {
        // Database error
        $_SESSION['error_message'] = "Error al actualizar la recomendación: " . $stmt->error;
    }

    // Close statement
    $stmt->close();
} catch (Exception $e) {
    // Catch any unexpected errors
    $_SESSION['error_message'] = "Ocurrió un error inesperado: " . $e->getMessage();
}

// Redirect back to recommendations list
header("Location: recomendations.php");
exit();