<?php 
/**
 * ARCHIVO: vistas/reportes.php
 * Centro de gestión de datos (Excel e Importación)
 */
include '../includes/header.php'; 
?>

<?php if (isset($_GET['import_success'])): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: '¡Proceso Completado!',
        html: `
            <div style="text-align: left; padding: 10px;">
                <p>✅ <b>Nuevos:</b> <?php echo $_GET['import_success']; ?></p>
                <p>🔄 <b>Actualizados:</b> <?php echo $_GET['updated'] ?? 0; ?></p>
                <?php if(isset($_GET['errors']) && $_GET['errors'] > 0): ?>
                    <p>❌ <b>Errores:</b> <?php echo $_GET['errors']; ?></p>
                <?php endif; ?>
            </div>
        `,
        confirmButtonColor: '#217346'
    });
</script>
<?php endif; ?>

<div class="container animate__animated animate__fadeIn">
    <div style="text-align: center; margin-bottom: 40px;">
        <h2 style="color: #FF5B60; font-size: 2.2rem; font-weight: 700;">Centro de Reportes y Datos</h2>
        <p style="color: #666; font-size: 1.1rem;">Gestiona la información estratégica de la Asociación de las Bienaventuranzas</p>
        <div style="width: 80px; height: 4px; background: #FF5B60; margin: 15px auto; border-radius: 2px;"></div>
    </div>

    <div class="grid-reportes">
        
        <div class="card-reporte">
            <div>
                <div class="emoji-icon">📊</div>
                <h3 class="card-title">Exportar a Excel</h3>
                <p class="card-text">Descarga todos los registros de asistencia calculados en formato .xlsx profesional para tu balance mensual.</p>
            </div>
            
            <a href="../controladores/reporteExcel.php" class="btn-exportar">
                📥 DESCARGAR EXCEL
            </a>
        </div>

        <div class="card-reporte">
            <div>
                <div class="emoji-icon">👥</div>
                <h3 class="card-title">Importar Colaboradores</h3>
                <p class="card-text">Sube un archivo .csv para registrar o actualizar empleados de forma masiva en el sistema.</p>
            </div>
            
            <form action="../controladores/importarController.php" method="POST" enctype="multipart/form-data" class="form-import">
                <div class="custom-file-upload">
                    <input type="file" name="archivo_csv" id="archivo_csv" accept=".csv" required style="display: none;">
                    
                    <label for="archivo_csv" id="drop-zone">
                        📁 Seleccionar archivo .csv
                    </label>
                    
                    <span id="file-name">Ningún archivo seleccionado</span>
                </div>

                <button type="submit" class="btn-importar">
                    🚀 SUBIR Y PROCESAR
                </button>
            </form>
        </div>

    </div>
</div>

<style>
    .grid-reportes {
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); 
        gap: 30px; 
        max-width: 1000px; 
        margin: 0 auto 50px auto;
    }

    .card-reporte {
        padding: 40px 30px; 
        border: 2px solid #f0f0f0; 
        border-radius: 25px; 
        text-align: center; 
        transition: all 0.4s ease; 
        background: #fff; 
        display: flex; 
        flex-direction: column; 
        justify-content: space-between; 
        box-shadow: 0 5px 15px rgba(0,0,0,0.02);
    }

    .card-reporte:hover {
        border-color: #FF5B60;
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(255, 91, 96, 0.1);
    }

    .emoji-icon { font-size: 60px; margin-bottom: 20px; }
    .card-title { margin-bottom: 15px; color: #333; font-size: 1.4rem; font-weight: 700; }
    .card-text { color: #888; margin-bottom: 25px; line-height: 1.5; font-size: 0.95rem; }

    .btn-exportar {
        background: #217346; 
        color: white;
        width: 100%; 
        text-decoration: none; 
        padding: 15px; 
        font-weight: 700; 
        display: inline-flex; 
        align-items: center; 
        justify-content: center; 
        gap: 10px; 
        border-radius: 12px;
        transition: 0.3s;
    }

    .btn-importar {
        background: #FF5B60; 
        color: white;
        width: 100%; 
        border: none; 
        padding: 15px; 
        font-weight: 700; 
        border-radius: 12px; 
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-exportar:hover, .btn-importar:hover {
        opacity: 0.9;
        transform: scale(1.02);
    }

    #drop-zone {
        display: block; 
        padding: 15px; 
        background: #fdfdfd; 
        border: 2px dashed #ddd; 
        border-radius: 15px; 
        cursor: pointer; 
        color: #666; 
        transition: 0.3s; 
        margin-bottom: 10px;
    }

    #file-name {
        display: block; 
        margin-bottom: 20px; 
        font-size: 0.85rem; 
        color: #999; 
        font-weight: 600; 
        min-height: 20px;
    }
</style>

<script>
    const inputCsv = document.getElementById('archivo_csv');
    const fileNameDisplay = document.getElementById('file-name');
    const dropZone = document.getElementById('drop-zone');

    inputCsv.addEventListener('change', function() {
        if (this.files && this.files.length > 0) {
            fileNameDisplay.innerHTML = "✅ " + this.files[0].name;
            fileNameDisplay.style.color = "#217346"; 
            dropZone.style.borderColor = "#217346";
            dropZone.style.background = "#f0fff4";
            dropZone.innerHTML = "📂 Archivo cargado";
        } else {
            fileNameDisplay.innerHTML = "Ningún archivo seleccionado";
            fileNameDisplay.style.color = "#999";
            dropZone.style.borderColor = "#ddd";
            dropZone.style.background = "#fdfdfd";
            dropZone.innerHTML = "📁 Seleccionar archivo .csv";
        }
    });
</script>

<?php include '../includes/footer.php'; ?>