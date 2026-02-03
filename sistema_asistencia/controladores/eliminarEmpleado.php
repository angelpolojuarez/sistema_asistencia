<?php
require_once '../config/db.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conexion, $_GET['id']);
    
    // Recomendado: Eliminación lógica (cambiar un estado) o física:
    $sql = "DELETE FROM empleados WHERE id = '$id'";
    
    if (mysqli_query($conexion, $sql)) {
        header("Location: ../vistas/registro_manual.php?status=deleted");
    } else {
        die("Error al eliminar: " . mysqli_error($conexion));
    }
}