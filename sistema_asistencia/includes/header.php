<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asistencia - Bienaventuranzas</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <?php 
    // Ajusta esta variable según el nombre de tu carpeta en htdocs
    $base_url = "/sistema_asistencia/"; 
    ?>

    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script src="<?php echo $base_url; ?>assets/js/main.js" defer></script>
</head>
<body>
    <header class="main-header">
        <div class="logo-container">
            <a href="<?php echo $base_url; ?>index.php" style="text-decoration: none; display: flex; align-items: center;">
                <img src="<?php echo $base_url; ?>assets/img/logo_bienaventuranzas.png" alt="Logo Asociación" class="logo">
                <span class="brand-name">
                    ASOCIACIÓN DE LAS <br>
                    <strong>BIENAVENTURANZAS</strong>
                </span>
            </a>
        </div>
        
        <nav class="nav-menu">
            <ul>
                <li>
                    <a href="<?php echo $base_url; ?>index.php">🏠 INICIO</a>
                </li>
                <li>
                    <a href="<?php echo $base_url; ?>vistas/registro_manual.php">📝 REGISTRO MANUAL</a>
                </li>
                <li>
                    <a href="<?php echo $base_url; ?>vistas/lista_asistencia.php">📋 LISTA DIARIA</a>
                </li>
                <li>
                    <a href="<?php echo $base_url; ?>vistas/reportes.php">📊 REPORTES</a>
                </li>
            </ul>
        </nav>
    </header>

    <div style="margin-top: 30px;"></div>