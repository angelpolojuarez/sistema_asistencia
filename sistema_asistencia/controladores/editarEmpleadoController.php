<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id       = mysqli_real_escape_string($conexion, $_POST['id']);
    $dni      = mysqli_real_escape_string($conexion, $_POST['dni']);
    $nombre   = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $apellido = mysqli_real_escape_string($conexion, $_POST['apellido']);
    $cargo    = mysqli_real_escape_string($conexion, $_POST['cargo']);

    $sql = "UPDATE empleados SET 
            dni = '$dni', 
            nombre = '$nombre', 
            apellido = '$apellido', 
            cargo = '$cargo' 
            WHERE id = '$id'";

    if (mysqli_query($conexion, $sql)) {
        header("Location: ../vistas/registro_manual.php?status=updated");
    } else {
        echo "Error al actualizar: " . mysqli_error($conexion);
    }
}