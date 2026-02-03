<?php
require_once '../config/db.php';

// Configuramos las cabeceras para descargar el archivo Excel
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Reporte_Asistencia_" . date('Y-m-d') . ".xls");

// Consulta para traer los datos con nombres y cargos
$query = "SELECT e.dni, e.nombre, e.apellido, e.cargo, r.fecha, r.hora_entrada, r.hora_salida, r.estado, r.observacion, r.horas_trabajadas 
          FROM registros r 
          INNER JOIN empleados e ON r.empleado_id = e.id 
          ORDER BY r.fecha DESC, e.apellido ASC";

$resultado = mysqli_query($conexion, $query);
?>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<table border="1">
    <thead>
        <tr style="background-color: #FF5B60; color: white;">
            <th>DNI</th>
            <th>Colaborador</th>
            <th>Cargo/Área</th>
            <th>Fecha</th>
            <th>Entrada</th>
            <th>Salida</th>
            <th>Estado</th>
            <th>Horas Trab.</th>
            <th>Observaciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($resultado)): ?>
        <tr>
            <td><?php echo $row['dni']; ?></td>
            <td><?php echo $row['nombre'] . " " . $row['apellido']; ?></td>
            <td><?php echo $row['cargo']; ?></td>
            <td><?php echo $row['fecha']; ?></td>
            <td><?php echo $row['hora_entrada']; ?></td>
            <td><?php echo $row['hora_salida']; ?></td>
            <td><?php echo $row['estado']; ?></td>
            <td><?php echo number_format($row['horas_trabajadas'], 2); ?></td>
            <td><?php echo $row['observacion']; ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>