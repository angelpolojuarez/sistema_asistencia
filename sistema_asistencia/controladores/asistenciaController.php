<?php
require_once '../config/db.php';

if (isset($_POST['dni'])) {
    $dni = mysqli_real_escape_string($conexion, $_POST['dni']);
    $fecha_actual = date('Y-m-d');
    $hora_actual = date('H:i:s');

    // 1. Buscar al empleado y su horario
    $consulta_emp = "SELECT id, nombre, horario_entrada FROM empleados WHERE dni = '$dni'";
    $res_emp = mysqli_query($conexion, $consulta_emp);

    if ($fila_emp = mysqli_fetch_assoc($res_emp)) {
        $emp_id = $fila_emp['id'];
        $nombre = $fila_emp['nombre'];
        $h_esperada = $fila_emp['horario_entrada'];

        // 2. Verificar si ya marcó hoy
        $consulta_asist = "SELECT id, hora_entrada, hora_salida FROM registros WHERE empleado_id = '$emp_id' AND fecha = '$fecha_actual'";
        $res_asist = mysqli_query($conexion, $consulta_asist);

        if (mysqli_num_rows($res_asist) == 0) {
            // --- REGISTRAR ENTRADA ---
            $tardanza = 0;
            if (strtotime($hora_actual) > strtotime($h_esperada)) {
                $tardanza = (strtotime($hora_actual) - strtotime($h_esperada)) / 60;
            }
            
            $sql = "INSERT INTO registros (empleado_id, fecha, hora_entrada, minutos_tardanza) 
                    VALUES ('$emp_id', '$fecha_actual', '$hora_actual', '$tardanza')";
            mysqli_query($conexion, $sql);
            echo json_encode(['status' => 'success', 'nombre' => $nombre, 'mensaje' => 'ENTRADA registrada', 'hora' => $hora_actual]);

        } else {
            // --- REGISTRAR SALIDA ---
            $asist = mysqli_fetch_assoc($res_asist);
            if ($asist['hora_salida'] == null) {
                $h_entrada = $asist['hora_entrada'];
                $segundos = strtotime($hora_actual) - strtotime($h_entrada);
                $horas_t = $segundos / 3600;

                $sql = "UPDATE registros SET hora_salida = '$hora_actual', horas_trabajadas = '$horas_t' WHERE id = " . $asist['id'];
                mysqli_query($conexion, $sql);
                echo json_encode(['status' => 'success', 'nombre' => $nombre, 'mensaje' => 'SALIDA registrada', 'hora' => $hora_actual]);
            } else {
                echo json_encode(['status' => 'success', 'nombre' => $nombre, 'mensaje' => 'Ya completaste tu jornada hoy', 'hora' => '--']);
            }
        }
    } else {
        echo json_encode(['status' => 'error', 'mensaje' => 'DNI no existe']);
    }
}