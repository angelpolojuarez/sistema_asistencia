<?php include '../includes/header.php'; ?>

<div class="container animate__animated animate__fadeIn">
    <div class="welcome-section" style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Planilla de Asistencia Diaria</h1>
            <p>Fecha: <strong><?php echo date('d/m/Y'); ?></strong></p>
        </div>
        <button class="btn-principal" onclick="abrirModalEmpleado()">+ Nuevo Trabajador</button>
    </div>

    <form id="form-planilla" action="../controladores/guardarPlanilla.php" method="POST">
        <table class="tabla-asistencia">
            <thead>
                <tr>
                    <th>DNI</th>
                    <th>Colaborador / Área</th>
                    <th>Estado de Asistencia</th>
                    <th>H. Entrada</th>
                    <th>H. Salida</th>
                    <th>Obs. / Justificación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>72458930</td>
                    <td>
                        <strong>Valery Lazaro</strong><br>
                        <small style="color: #888;">Área: Administración</small>
                    </td>
                    <td>
                        <select name="estado[]" class="select-asistencia">
                            <option value="presente">✅ A tiempo</option>
                            <option value="tarde">⏰ Tardanza</option>
                            <option value="falta_j">📄 Falta Justificada</option>
                            <option value="falta_i">❌ Falta Injustificada</option>
                        </select>
                    </td>
                    <td><input type="time" name="entrada[]" value="08:00"></td>
                    <td><input type="time" name="salida[]" value="17:00"></td>
                    <td><input type="text" name="nota[]" placeholder="Ej: Cita médica"></td>
                    <td>
                        <button type="button" class="btn-accion btn-edit">✏️</button>
                    </td>
                </tr>
            </tbody>
        </table>

        <div style="margin-top: 30px; text-align: right;">
            <button type="submit" class="btn-principal" style="background: #217346;">
                💾 CONFIRMAR Y GUARDAR PLANILLA
            </button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>