/**
 * ARCHIVO: assets/js/main.js
 * Sistema de Asistencia - Asociación de las Bienaventuranzas
 */

// 1. FUNCIÓN PARA REGISTRAR NUEVO EMPLEADO (Ventana emergente)
function nuevoEmpleado() {
    Swal.fire({
        title: 'Registrar Nuevo Colaborador',
        html: `
            <div style="text-align:left;">
                <label style="font-weight:bold;">DNI:</label>
                <input id="swal-dni" class="swal2-input" placeholder="8 dígitos" maxlength="8">
                <label style="font-weight:bold;">Nombres:</label>
                <input id="swal-nombre" class="swal2-input" placeholder="Nombres">
                <label style="font-weight:bold;">Apellidos:</label>
                <input id="swal-apellido" class="swal2-input" placeholder="Apellidos">
                <label style="font-weight:bold;">Horario de Entrada:</label>
                <input id="swal-horario" class="swal2-input" type="time" value="08:00">
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Guardar',
        confirmButtonColor: '#FF5B60',
        cancelButtonText: 'Cancelar',
        preConfirm: () => {
            const dni = document.getElementById('swal-dni').value;
            const nombre = document.getElementById('swal-nombre').value;
            const apellido = document.getElementById('swal-apellido').value;
            const horario = document.getElementById('swal-horario').value;

            if (!dni || !nombre || !apellido) {
                Swal.showValidationMessage('Por favor llena todos los campos obligatorios');
                return false;
            }

            let datos = new FormData();
            datos.append('dni', dni);
            datos.append('nombre', nombre);
            datos.append('apellido', apellido);
            datos.append('horario', horario);

            return fetch('../controladores/empleadoController.php', {
                method: 'POST',
                body: datos
            })
            .then(response => response.json())
            .catch(error => { Swal.showValidationMessage(`Error: ${error}`) });
        }
    }).then((result) => {
        if (result.value && result.value.status === 'success') {
            Swal.fire('¡Éxito!', 'Empleado guardado correctamente', 'success')
            .then(() => { location.reload(); });
        }
    });
}

// 2. FUNCIÓN PARA BUSCAR/MARCAR ASISTENCIA (Desde el Index principal)
function buscarEmpleado() {
    let dni = document.getElementById('dni_input').value;

    if (dni.length < 8) {
        Swal.fire({ icon: 'warning', title: 'DNI Incompleto', text: 'Debe tener 8 dígitos', confirmButtonColor: '#FF5B60' });
        return;
    }

    let datos = new FormData();
    datos.append('dni', dni);

    fetch('controladores/asistenciaController.php', {
        method: 'POST',
        body: datos
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            document.getElementById('resultado').innerHTML = `
                <div class="animate__animated animate__bounceIn" style="padding: 25px; background: #f0fff4; border: 2px solid #c6f6d5; border-radius: 15px; text-align: center; width: 100%;">
                    <h2 style="color: #2f855a;">¡Hola, ${data.nombre}!</h2>
                    <p style="font-size: 1.2rem; color: #38a169;">${data.mensaje}</p>
                    <p style="font-weight: bold; font-size: 1.5rem; color: #276749;">🕒 ${data.hora}</p>
                </div>
            `;
            document.getElementById('dni_input').value = '';
            setTimeout(() => { document.getElementById('resultado').innerHTML = ''; }, 5000);
        } else {
            Swal.fire({ icon: 'error', title: 'Error', text: data.mensaje, confirmButtonColor: '#FF5B60' });
        }
    })
    .catch(err => console.error("Error en marcador:", err));
}

// 3. FUNCIÓN PARA EDITAR REGISTRO INDIVIDUAL (Desde Registro Manual)
function editarRegistro(datos) {
    Swal.fire({
        title: 'Editar Registro',
        html: `
            <div style="text-align:left;">
                <p><strong>Colaborador:</strong> ${datos.nombre} ${datos.apellido}</p>
                <label>Hora Entrada:</label>
                <input id="edit-entrada" class="swal2-input" type="time" value="${datos.hora_entrada}">
                <label>Hora Salida:</label>
                <input id="edit-salida" class="swal2-input" type="time" value="${datos.hora_salida || ''}">
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Actualizar',
        confirmButtonColor: '#FF5B60',
        preConfirm: () => {
            const h_entrada = document.getElementById('edit-entrada').value;
            const h_salida = document.getElementById('edit-salida').value;

            let formData = new FormData();
            formData.append('id_registro', datos.id);
            formData.append('hora_entrada', h_entrada);
            formData.append('hora_salida', h_salida);

            return fetch('../controladores/editarController.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .catch(error => { Swal.showValidationMessage(`Error: ${error}`) });
        }
    }).then((result) => {
        if (result.isConfirmed && result.value.status === 'success') {
            Swal.fire('¡Éxito!', 'Registro actualizado', 'success')
            .then(() => { location.reload(); });
        }
    });
}

// 4. FUNCIÓN PARA GUARDAR PLANILLA DIARIA MASIVA (Botón Verde)
function confirmarPlanilla() {
    Swal.fire({
        title: '¿Finalizar registro diario?',
        text: "Se guardará la asistencia de todos los colaboradores actuales.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#217346',
        cancelButtonColor: '#333',
        confirmButtonText: 'Sí, guardar todo',
        cancelButtonText: 'Revisar'
    }).then((result) => {
        if (result.isConfirmed) {
            const formulario = document.getElementById('formPlanilla');
            if (formulario) {
                formulario.submit(); // Envía los datos al planillaController.php
            } else {
                Swal.fire('Error', 'No se encontró el formulario de la planilla', 'error');
            }
        }
    });
}