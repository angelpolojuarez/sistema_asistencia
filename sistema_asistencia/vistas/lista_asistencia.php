<?php 
include '../includes/header.php'; 
require_once '../config/db.php';

$busqueda = isset($_GET['buscar']) ? mysqli_real_escape_string($conexion, $_GET['buscar']) : '';
$fecha_filtro = isset($_GET['fecha']) ? $_GET['fecha'] : '';

$sql = "SELECT r.*, e.nombre, e.apellido, e.dni 
        FROM registros r 
        INNER JOIN empleados e ON r.empleado_id = e.id WHERE 1=1";

if (!empty($busqueda)) {
    $sql .= " AND (e.nombre LIKE '%$busqueda%' OR e.apellido LIKE '%$busqueda%' OR e.dni LIKE '%$busqueda%')";
}

if (!empty($fecha_filtro)) {
    $sql .= " AND r.fecha = '$fecha_filtro'";
}

$sql .= " ORDER BY r.fecha DESC, r.hora_entrada DESC LIMIT 100";
$resultado = mysqli_query($conexion, $sql);
?>

<div class="container animate__animated animate__fadeIn">
    <div style="background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); margin-bottom: 25px;">
        <form method="GET" action="" style="display: flex; gap: 20px; align-items: flex-end; flex-wrap: wrap;">
            <div style="flex: 2; min-width: 250px;">
                <label style="display:block; font-size: 11px; font-weight: 800; margin-bottom: 8px; color: #FF5B60; text-transform: uppercase;">Buscar Colaborador</label>
                <input type="text" name="buscar" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Escribe nombre o DNI..." style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #eee; background: #fafafa;">
            </div>
            <div style="flex: 1; min-width: 150px;">
                <label style="display:block; font-size: 11px; font-weight: 800; margin-bottom: 8px; color: #FF5B60; text-transform: uppercase;">Por Fecha</label>
                <input type="date" name="fecha" value="<?php echo $fecha_filtro; ?>" style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #eee; background: #fafafa;">
            </div>
            <button type="submit" class="btn-principal" style="background: #FF5B60; border: none; padding: 13px 25px; border-radius: 10px; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                🔍 FILTRAR
            </button>
            <a href="lista_asistencia.php" style="color: #999; font-size: 13px; text-decoration: none; padding-bottom: 12px;">Limpiar</a>
        </form>
    </div>

    <div style="background: #fff; padding: 20px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow-x: auto;">
        <table class="tabla-asistencia" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #FF5B60; color: white;">
                    <th style="padding: 15px; border-radius: 15px 0 0 0;">FECHA</th>
                    <th style="text-align: left;">COLABORADOR</th>
                    <th>ENTRADA</th>
                    <th>SALIDA</th>
                    <th>ESTADO</th>
                    <th>HORAS</th> <th style="border-radius: 0 15px 0 0;">OBSERVACIÓN</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($resultado) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($resultado)): ?>
                    <tr style="border-bottom: 1px solid #f5f5f5;">
                        <td style="padding: 18px; text-align: center;"><strong><?php echo date('d/m/Y', strtotime($row['fecha'])); ?></strong></td>
                        <td style="padding: 15px;">
                            <span style="color: #333; font-weight: 700;"><?php echo $row['nombre'] . " " . $row['apellido']; ?></span><br>
                            <small style="color: #FF5B60; font-weight: 700;"><?php echo $row['dni']; ?></small>
                        </td>
                        <td style="text-align: center; color: #217346; font-weight: 700;"><?php echo $row['hora_entrada']; ?></td>
                        <td style="text-align: center; color: #e11d48; font-weight: 700;">
                            <?php echo ($row['hora_salida'] && $row['hora_salida'] != '00:00:00') ? $row['hora_salida'] : '--:--'; ?>
                        </td>
                        <td style="text-align: center;">
                            <?php 
                                $bg = "#f0f0f0"; $color = "#555";
                                switch($row['estado']) {
                                    case 'A tiempo': $bg = "#e6fffa"; $color = "#2c7a7b"; break;
                                    case 'Tardanza': $bg = "#fffaf0"; $color = "#9c4221"; break;
                                    case 'Falta Justificada': $bg = "#ebf8ff"; $color = "#2b6cb0"; break;
                                    case 'Falta Injustificada': $bg = "#fff5f5"; $color = "#c53030"; break;
                                }
                            ?>
                            <span style="padding: 6px 12px; border-radius: 12px; font-size: 0.7rem; font-weight: 800; background: <?php echo $bg; ?>; color: <?php echo $color; ?>; text-transform: uppercase;">
                                <?php echo $row['estado']; ?>
                            </span>
                        </td>
                        <td style="text-align: center; font-weight: 800; color: #444;">
                            <?php echo number_format($row['horas_trabajadas'], 2); ?> h
                        </td>
                        <td style="padding: 15px;">
                            <small style="color: #777; font-style: italic;"><?php echo $row['observacion'] ?: '-'; ?></small>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align: center; padding: 50px; color: #999;">No hay registros con esos filtros.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
    /* BOTÓN FILTRAR EN AMARILLO */
    .btn-buscar-yellow {
        background: #FFD700;
        color: #000;
        border: none;
        padding: 12px 25px;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
        box-shadow: 0 4px 10px rgba(255, 215, 0, 0.2);
    }
    
    .btn-buscar-yellow:hover {
        background: #FFC107;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(255, 215, 0, 0.4);
    }

    /* Ajuste para que las filas no se vean secas */
    .tabla-asistencia tr:hover {
        background-color: #fffdf2 !important; /* Un toque amarillento al pasar el mouse */
    }
</style>

<?php include '../includes/footer.php'; ?>