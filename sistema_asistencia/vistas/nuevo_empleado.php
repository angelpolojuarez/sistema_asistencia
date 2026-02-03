<?php include '../includes/header.php'; ?>

<div class="container animate__animated animate__fadeInUp" style="max-width: 800px;">
    
    <div style="margin-bottom: 30px;">
        <a href="registro_manual.php" class="btn-volver" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none; color: #666; font-weight: 600;">
            ← Volver a la Planilla Diaria
        </a>
    </div>

    <div class="welcome-section" style="text-align: center; margin-bottom: 40px;">
        <div style="font-size: 50px; margin-bottom: 10px;">👤</div>
        <h2 style="color: #FF5B60; font-size: 2rem; margin-bottom: 10px; font-weight: 700;">Nuevo Colaborador</h2>
        <p style="color: #666;">Ingresa la información oficial para dar de alta en el sistema de asistencia.</p>
        <div style="width: 60px; height: 4px; background: #FF5B60; margin: 20px auto; border-radius: 2px;"></div>
    </div>

    <form id="formNuevoEmpleado" class="form-estilizado" style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid #f0f0f0;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
            
            <div style="grid-column: span 2;">
                <label style="display: block; margin-bottom: 8px; font-weight: 700; color: #444; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">
                    N° DE DOCUMENTO (DNI)
                </label>
                <input type="text" id="dni" name="dni" maxlength="8" placeholder="Ej: 72458930" required 
                       style="width: 100%; padding: 15px; border: 2px solid #eee; border-radius: 12px; font-size: 1rem; transition: 0.3s;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 700; color: #444; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">
                    NOMBRES
                </label>
                <input type="text" id="nombre" name="nombre" placeholder="Nombres completos" required 
                       style="width: 100%; padding: 15px; border: 2px solid #eee; border-radius: 12px; font-size: 1rem; transition: 0.3s;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 700; color: #444; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">
                    APELLIDOS
                </label>
                <input type="text" id="apellido" name="apellido" placeholder="Apellidos completos" required 
                       style="width: 100%; padding: 15px; border: 2px solid #eee; border-radius: 12px; font-size: 1rem; transition: 0.3s;">
            </div>

            <div style="grid-column: span 2;">
                <label style="display: block; margin-bottom: 8px; font-weight: 700; color: #444; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">
                    CARGO O ÁREA DESIGNADA
                </label>
                <input type="text" id="cargo" name="cargo" placeholder="Ej: Administración, Enfermería, Cocina..." required 
                       style="width: 100%; padding: 15px; border: 2px solid #eee; border-radius: 12px; font-size: 1rem; border-left: 6px solid #FF5B60; transition: 0.3s;">
            </div>

            <div style="grid-column: span 2; margin-top: 20px;">
                <button type="submit" id="btnGuardar" class="btn-principal" style="width: 100%; padding: 20px; font-size: 1.1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; cursor: pointer;">
                    ✨ REGISTRAR E INCORPORAR
                </button>
            </div>
        </div>
    </form>
</div>

<style>
    /* Efecto dinámico al seleccionar campos */
    input:focus {
        border-color: #FF5B60 !important;
        background-color: #fffafa;
        outline: none;
        box-shadow: 0 8px 20px rgba(255, 91, 96, 0.1);
    }
    
    .btn-principal:disabled {
        background-color: #ccc !important;
        cursor: not-allowed;
    }
</style>

<script>
document.getElementById('formNuevoEmpleado').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const btn = document.getElementById('btnGuardar');
    const originalText = btn.innerHTML;
    
    // Cambiar estado a "Procesando"
    btn.innerHTML = '<span class="animate__animated animate__flash animate__infinite">⏳ PROCESANDO...</span>';
    btn.disabled = true;

    let datos = new FormData(this);

    fetch('../controladores/empleadoController.php', {
        method: 'POST',
        body: datos
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success') {
            // VENTANA EMERGENTE DE ÉXITO (SweetAlert2)
            Swal.fire({
                title: '¡Registro Exitoso!',
                text: 'El colaborador ha sido incorporado a la Asociación.',
                icon: 'success',
                confirmButtonColor: '#FF5B60',
                confirmButtonText: 'Entendido'
            }).then(() => {
                window.location.href = 'registro_manual.php';
            });
        } else {
            // VENTANA DE ERROR
            Swal.fire({
                title: 'Error en el registro',
                text: data.message || 'No se pudo guardar la información.',
                icon: 'error',
                confirmButtonColor: '#333'
            });
            // Restaurar botón si falla
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error crítico', 'No hay conexión con el servidor.', 'error');
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
});
</script>

<?php include '../includes/footer.php'; ?>