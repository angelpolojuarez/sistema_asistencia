<?php 
include '../includes/header.php'; 
require_once '../config/db.php';

// Consulta de empleados
$query_empleados = "SELECT id, dni, nombre, apellido, cargo FROM empleados ORDER BY apellido ASC";
$resultado_emp = mysqli_query($conexion, $query_empleados);
?>

<div class="container animate__animated animate__fadeIn">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px;">
        <div>
            <h2 style="color: #FF5B60; margin: 0; font-weight: 700;">Planilla Diaria de Asistencia</h2>
            <p style="color: #888; margin: 5px 0 0 0;">Complete los registros de hoy para todo el personal</p>
        </div>
        <div style="display: flex; gap: 12px;">
            <a href="lista_asistencia.php" class="btn-amarillo-suave">
                📋 Ver Historial
            </a>
            <button onclick="window.location.href='nuevo_empleado.php'" class="btn-principal" style="background: #FF5B60; border:none;">
                + Nuevo Colaborador
            </button>
        </div>
    </div>

    <form action="../controladores/planillaController.php" method="POST" id="formPlanilla">
        <div class="tabla-contenedor"> 
            <table class="tabla-asistencia">
                <thead>
                    <tr>
                        <th style="width: 120px;">DNI</th>
                        <th style="text-align: left;">COLABORADOR / CARGO</th>
                        <th>ESTADO</th>
                        <th>H. ENTRADA</th>
                        <th>H. SALIDA</th>
                        <th>OBSERVACIONES</th>
                        <th style="width: 110px;">ACCIONES</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($emp = mysqli_fetch_assoc($resultado_emp)): ?>
                    <tr>
                        <td style="text-align: center;"><strong><?php echo $emp['dni']; ?></strong></td>
                        <td style="text-align: left;">
                            <span style="font-weight: 700; color: #333;"><?php echo $emp['nombre'] . " " . $emp['apellido']; ?></span><br>
                            <small style="color: #FF5B60; font-weight: 700; text-transform: uppercase; font-size: 10px;"><?php echo $emp['cargo']; ?></small>
                            <input type="hidden" name="empleado_id[]" value="<?php echo $emp['id']; ?>">
                        </td>
                        <td>
                            <select name="estado[]" class="input-moderno select-capsula">
                                <option value="A tiempo">✅ A tiempo</option>
                                <option value="Tardanza">⏰ Tardanza</option>
                                <option value="Falta Justificada">📄 Falta Justificada</option>
                                <option value="Falta Injustificada">❌ Falta Injustificada</option>
                            </select>
                        </td>
                        <td><input type="time" name="entrada[]" value="08:00" class="input-moderno time-capsula"></td>
                        <td><input type="time" name="salida[]" value="17:00" class="input-moderno time-capsula"></td>
                        <td>
                            <input type="text" name="nota[]" placeholder="Agregar nota..." class="input-moderno">
                        </td>
                        <td>
                            <div style="display: flex; gap: 8px; justify-content: center;">
                                <a href="editar_empleado.php?id=<?php echo $emp['id']; ?>" class="btn-accion-new edit-soft" title="Editar">✏️</a>
                                <button type="button" onclick="confirmarEliminar(<?php echo $emp['id']; ?>, '<?php echo $emp['nombre']; ?>')" class="btn-accion-new del-red" title="Eliminar">🗑️</button>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div style="margin-top: 40px; text-align: center; margin-bottom: 40px;">
            <button type="button" onclick="validarYEnviar()" class="btn-guardar-planilla">
                💾 GUARDAR PLANILLA DE HOY
            </button>
        </div>
    </form>
</div>

<style>
    /* CONTENEDOR DE TABLA */
    .tabla-contenedor {
        background: #fff; 
        border-radius: 20px; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
        overflow: hidden;
        border: 1px solid #f0f0f0;
    }

    /* INPUTS MODERNOS (REDONDEADOS) */
    .input-moderno {
        border: 1px solid #e8e8e8;
        background-color: #fafafa;
        padding: 10px 15px;
        border-radius: 25px; /* EFECTO CÁPSULA */
        font-size: 13px;
        color: #444;
        outline: none;
        transition: all 0.3s ease;
        width: 100%;
    }

    .input-moderno:focus {
        border-color: #FFEE58;
        background-color: #fff;
        box-shadow: 0 0 10px rgba(255, 249, 196, 0.6);
    }

    .select-capsula {
        cursor: pointer;
        min-width: 160px;
    }

    .time-capsula {
        width: 110px;
        text-align: center;
    }

    /* BOTONES SUPERIORES */
    .btn-amarillo-suave {
        background-color: #FFF9C4; /* Amarillo Crema */
        color: #856404;
        padding: 12px 25px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 13px;
        border: 1px solid #FFEE58;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: 0.3s;
    }

    .btn-amarillo-suave:hover {
        background-color: #FFF176;
        transform: translateY(-2px);
    }

    /* BOTONES DE ACCIÓN EN TABLA */
    .btn-accion-new {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: 0.2s;
    }

    .edit-soft {
        background: #FFF9C4;
        border: 1px solid #FFEE58;
        color: #856404;
    }

    .edit-soft:hover {
        background: #FFEE58;
        transform: scale(1.1);
    }

    .del-red {
        background: #FFEBEE;
        border: 1px solid #FFCDD2;
        color: #C62828;
    }

    .del-red:hover {
        background: #EF5350;
        color: white;
        transform: scale(1.1);
    }

    /* BOTÓN GUARDAR (VERDE) */
    .btn-guardar-planilla {
        background: #217346;
        color: white;
        padding: 18px 60px;
        border: none;
        border-radius: 50px; /* Súper redondeado */
        font-size: 15px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 10px 20px rgba(33,115,70,0.2);
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .btn-guardar-planilla:hover {
        background: #1a5c38;
        transform: translateY(-3px);
        box-shadow: 0 15px 25px rgba(33,115,70,0.3);
    }
</style>

<script>
function validarYEnviar() {
    Swal.fire({
        title: '¿Guardar planilla?',
        text: "Se registrará la asistencia de hoy en el historial.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#217346',
        cancelButtonColor: '#333',
        confirmButtonText: 'Sí, guardar ahora',
        cancelButtonText: 'Revisar'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('formPlanilla').submit();
        }
    });
}

function confirmarEliminar(id, nombre) {
    Swal.fire({
        title: '¿Eliminar a ' + nombre + '?',
        text: "Esto quitará al colaborador de la lista.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "../controladores/eliminarEmpleado.php?id=" + id;
        }
    });
}
</script>

<?php include '../includes/footer.php'; ?>