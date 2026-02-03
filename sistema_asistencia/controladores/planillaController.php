<?php
/**
 * ARCHIVO: controladores/planillaController.php
 * Este archivo RECIBE los datos del formulario y los guarda en la base de datos.
 */
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['empleado_id'])) {
    
    $fecha_actual = date('Y-m-d');
    $empleados    = $_POST['empleado_id'];
    $estados      = $_POST['estado'];
    $entradas     = $_POST['entrada'];
    $salidas      = $_POST['salida'];
    $notas        = $_POST['nota']; // Estas son las observaciones

    $hubo_error = false;

    foreach ($empleados as $i => $id) {
        $id_emp  = mysqli_real_escape_string($conexion, $id);
        $estado  = mysqli_real_escape_string($conexion, $estados[$i]);
        $entrada = mysqli_real_escape_string($conexion, $entradas[$i]);
        $salida  = mysqli_real_escape_string($conexion, $salidas[$i]);
        $nota    = mysqli_real_escape_string($conexion, $notas[$i]);

        // Cálculo automático de horas trabajadas
        $t1 = strtotime($entrada);
        $t2 = strtotime($salida);
        $horas = 0;
        if ($t2 > $t1) {
            $diff = $t2 - $t1;
            $horas = round($diff / 3600, 2);
        }

        // Revisamos si ya se marcó asistencia hoy para no duplicar
        $check = "SELECT id FROM registros WHERE empleado_id = '$id_emp' AND fecha = '$fecha_actual'";
        $res_check = mysqli_query($conexion, $check);

        if (mysqli_num_rows($res_check) > 0) {
            // Si ya existe, actualizamos
            $sql = "UPDATE registros SET 
                    hora_entrada = '$entrada', 
                    hora_salida = '$salida', 
                    estado = '$estado', 
                    horas_trabajadas = '$horas', 
                    observacion = '$nota' 
                    WHERE empleado_id = '$id_emp' AND fecha = '$fecha_actual'";
        } else {
            // Si no existe, insertamos nuevo
            $sql = "INSERT INTO registros (empleado_id, fecha, hora_entrada, hora_salida, estado, horas_trabajadas, observacion) 
                    VALUES ('$id_emp', '$fecha_actual', '$entrada', '$salida', '$estado', '$horas', '$nota')";
        }

        if (!mysqli_query($conexion, $sql)) {
            $hubo_error = true;
        }
    }

    if (!$hubo_error) {
        // Si todo salió bien, vamos al historial que me pasaste arriba
        header("Location: ../vistas/lista_asistencia.php?status=success");
    } else {
        echo "Error al guardar: " . mysqli_error($conexion);
    }
    exit;

} else {
    header("Location: ../vistas/registro_manual.php");
    exit;
}