<?php 
/**
 * ARCHIVO: index.php
 * Vista principal del marcador de asistencia
 */
include 'includes/header.php'; 
?>

<div class="container animate__animated animate__fadeIn">
    
    <div class="welcome-section" style="text-align: center; margin-bottom: 40px;">
        <h1 style="color: #FF5B60; font-weight: 600; font-size: 2.5rem; margin-bottom: 10px;">
            Control de Asistencia
        </h1>
        <p style="color: #666; font-size: 1.1rem;">
            Asociación de las Bienaventuranzas
        </p>
        <hr style="width: 50px; border: 2px solid #FF5B60; margin: 20px auto;">
        <p style="color: #888;">Por favor, ingrese su DNI para registrar su entrada o salida del día.</p>
    </div>

    <div class="search-box" style="display: flex; justify-content: center; gap: 15px; margin-bottom: 20px;">
        <input type="text" 
               id="dni_input" 
               placeholder="Escribe tu DNI" 
               maxlength="8" 
               onkeypress="if(event.key === 'Enter') buscarEmpleado()"
               style="padding: 18px; width: 350px; border: 2px solid #eee; border-radius: 12px; font-size: 20px; outline: none; transition: 0.3s; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
        
        <button onclick="buscarEmpleado()" 
                id="btn-registrar" 
                class="btn-principal" 
                style="padding: 0 40px; font-size: 16px; text-transform: uppercase; letter-spacing: 1px;">
            Registrar
        </button>
    </div>

    <p style="text-align: center; font-size: 0.85rem; color: #bbb; margin-bottom: 40px;">
        Presiona Enter o haz clic en Registrar para procesar.
    </p>

    <div id="resultado" style="min-height: 150px; display: flex; justify-content: center; align-items: flex-start;">
        </div>

</div>

<script>
    const inputDni = document.getElementById('dni_input');
    
    // Al entrar al input, resaltar con el color de la marca
    inputDni.addEventListener('focus', () => { 
        inputDni.style.borderColor = '#FF5B60';
        inputDni.style.boxShadow = '0 4px 12px rgba(255, 91, 96, 0.1)';
    });
    
    // Al salir, volver al color neutro
    inputDni.addEventListener('blur', () => { 
        inputDni.style.borderColor = '#eee';
        inputDni.style.boxShadow = 'none';
    });

    // Autoenfoque al cargar la página para mayor rapidez
    window.onload = () => inputDni.focus();
</script>

<?php 
// Incluimos el footer para cerrar body y html
include 'includes/footer.php'; 
?>