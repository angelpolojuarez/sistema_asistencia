<?php 
/**
 * ARCHIVO: vistas/editar_empleado.php
 */
include '../includes/header.php'; 
require_once '../config/db.php';

// Validar que el ID exista
if (!isset($_GET['id'])) {
    header("Location: registro_manual.php");
    exit;
}

$id = mysqli_real_escape_string($conexion, $_GET['id']);
$query = "SELECT * FROM empleados WHERE id = '$id'";
$res = mysqli_query($conexion, $query);
$emp = mysqli_fetch_assoc($res);

if (!$emp) {
    die("Empleado no encontrado.");
}
?>

<div class="container animate__animated animate__fadeIn">
    <div style="max-width: 600px; margin: 40px auto;">
        
        <a href="registro_manual.php" style="text-decoration: none; color: #666; font-weight: 600; display: inline-block; margin-bottom: 20px;">
            ← Volver a la planilla
        </a>

        <div style="background: #fff; padding: 40px; border-radius: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); border: 1px solid #f0f0f0;">
            <div style="text-align: center; margin-bottom: 30px;">
                <div style="font-size: 50px; margin-bottom: 10px;">👤</div>
                <h2 style="color: #333; margin: 0;">Editar Colaborador</h2>
                <p style="color: #888;">Actualiza la información de <strong><?php echo $emp['nombre']; ?></strong></p>
            </div>

            <form action="../controladores/editarEmpleadoController.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $emp['id']; ?>">

                <div class="grupo-input">
                    <label>Número de DNI</label>
                    <input type="text" name="dni" value="<?php echo $emp['dni']; ?>" required maxlength="8">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="grupo-input">
                        <label>Nombres</label>
                        <input type="text" name="nombre" value="<?php echo $emp['nombre']; ?>" required>
                    </div>
                    <div class="grupo-input">
                        <label>Apellidos</label>
                        <input type="text" name="apellido" value="<?php echo $emp['apellido']; ?>" required>
                    </div>
                </div>

                <div class="grupo-input">
                    <label>Cargo o Área</label>
                    <select name="cargo" class="select-personalizado">
                        <option value="Limpieza" <?php echo ($emp['cargo'] == 'Limpieza') ? 'selected' : ''; ?>>Limpieza</option>
                        <option value="Cocina" <?php echo ($emp['cargo'] == 'Cocina') ? 'selected' : ''; ?>>Cocina</option>
                        <option value="Administración" <?php echo ($emp['cargo'] == 'Administración') ? 'selected' : ''; ?>>Administración</option>
                        <option value="Mantenimiento" <?php echo ($emp['cargo'] == 'Mantenimiento') ? 'selected' : ''; ?>>Mantenimiento</option>
                        <option value="General" <?php echo ($emp['cargo'] == 'General') ? 'selected' : ''; ?>>General / Otros</option>
                    </select>
                </div>

                <div style="margin-top: 30px;">
                    <button type="submit" class="btn-guardar">
                        💾 ACTUALIZAR DATOS
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .grupo-input { margin-bottom: 20px; }
    .grupo-input label { display: block; font-size: 13px; font-weight: 700; color: #555; margin-bottom: 8px; text-transform: uppercase; }
    .grupo-input input, .select-personalizado {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #eee;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        transition: 0.3s;
    }
    .grupo-input input:focus { border-color: #FF5B60; outline: none; background: #fffafa; }
    
    .btn-guardar {
        width: 100%;
        padding: 15px;
        background: #FF5B60;
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
        box-shadow: 0 8px 15px rgba(255, 91, 96, 0.2);
    }
    .btn-guardar:hover { transform: translateY(-2px); opacity: 0.9; }
</style>