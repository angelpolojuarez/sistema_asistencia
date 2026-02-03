<?php
/**
 * ARCHIVO: controladores/excelController.php
 * Genera el reporte descargable en Excel
 */
require_once '../config/db.php';

// Configuración de cabeceras para descarga inmediata
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Reporte_Asistencia_ADLB_" . date('d-m-Y') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

// Consulta para obtener los datos con nombres de empleados
$query = "SELECT 
            e.dni, 
            e.nombre, 
            e.apellido, 
            r.fecha, 
            r.hora_entrada, 
            r.hora_salida, 
            r.minutos_tardanza, 
            r.horas_trabajadas 
          FROM registros r 
          INNER JOIN empleados e ON r.empleado_id = e.id 
          ORDER BY r.fecha DESC, r.hora_entrada DESC";

$resultado = mysqli_query($conexion, $query);
?>

<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<table border="1">
    <thead>
        <tr>
            <th colspan="7" style="background-color: #f8f9fa; color: #FF5B60; font-size: 16px; font-weight: bold; height: 40px; vertical-align: middle;">
                ASOCIACIÓN DE LAS BIENAVENTURANZAS - REPORTE DE ASISTENCIA
            </th>
        </tr>
        <tr style="background-color: #FF5B60; color: white; font-weight: bold;">
            <th style="width: 100px;">DNI</th>
            <th style="width: 250px;">Colaborador</th>
            <th style="width: 100px;">Fecha</th>
            <th style="width: 100px;">H. Entrada</th>
            <th style="width: 100px;">H. Salida</th>
            <th style="width: 120px;">Tardanza (Min)</th>
            <th style="width: 120px;">Horas Trabajadas</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($resultado)): ?>
        <tr>
            <td style="text-align: left;"><?php echo " " . $row['dni']; ?></td>
            <td><?php echo mb_strtoupper($row['nombre'] . " " . $row['apellido'], 'UTF-8'); ?></td>
            <td><?php echo date('d/m/Y', strtotime($row['fecha'])); ?></td>
            <td><?php echo $row['hora_entrada']; ?></td>
            <td><?php echo ($row['hora_salida'] != '00:00:00') ? $row['hora_salida'] : 'Sin marcar'; ?></td>
            <td style="<?php echo ($row['minutos_tardanza'] > 0) ? 'color: red;' : ''; ?>">
                <?php echo $row['minutos_tardanza']; ?> min
            </td>
            <td style="font-weight: bold;">
                <?php echo number_format($row['horas_trabajadas'], 2); ?> hrs
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>