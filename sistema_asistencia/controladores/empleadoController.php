<?php
require_once '../config/db.php';

// Indicamos que la respuesta será en formato JSON para que el formulario la entienda
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $dni = mysqli_real_escape_string($conexion, $_POST['dni']);
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $apellido = mysqli_real_escape_string($conexion, $_POST['apellido']);
    $cargo = mysqli_real_escape_string($conexion, $_POST['cargo']);

    // Insertamos incluyendo la nueva columna 'cargo'
    $sql = "INSERT INTO empleados (dni, nombre, apellido, cargo) 
            VALUES ('$dni', '$nombre', '$apellido', '$cargo')";

    if (mysqli_query($conexion, $sql)) {
        // Respuesta de éxito
        echo json_encode(['status' => 'success', 'message' => 'Colaborador registrado correctamente']);
    } else {
        // Respuesta de error (ej: DNI duplicado)
        echo json_encode(['status' => 'error', 'message' => 'Error al guardar: ' . mysqli_error($conexion)]);
    }
}
?>