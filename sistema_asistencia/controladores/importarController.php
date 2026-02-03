<?php
require_once '../config/db.php';

// 1. SOLUCIÓN AL ERROR DE COLLATION: Forzar idioma de conexión
mysqli_set_charset($conexion, "utf8mb4");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['archivo_csv'])) {
    $file = $_FILES['archivo_csv'];

    // Validar extensión
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    if (strtolower($ext) !== 'csv') {
        die("Error: Solo se permiten archivos .csv");
    }

    if (($handle = fopen($file['tmp_name'], "r")) !== FALSE) {
        
        // 2. DETECTAR DELIMITADOR (Excel usa ; en español, Google Sheets usa ,)
        $linea1 = fgets($handle);
        $delimitador = (strpos($linea1, ';') !== false) ? ';' : ',';
        rewind($handle); // Volver al inicio del archivo

        // Omitir la primera línea (encabezados)
        fgetcsv($handle, 1000, $delimitador);

        $insertados = 0;
        $actualizados = 0;
        $errores = 0;

        while (($data = fgetcsv($handle, 1000, $delimitador)) !== FALSE) {
            
            // 3. EVITAR "UNDEFINED ARRAY KEY": Validar que la fila tenga datos
            if (empty($data[0]) || count($data) < 3) continue;

            // Limpiar datos (quitar espacios y caracteres extraños)
            $dni      = mysqli_real_escape_string($conexion, preg_replace('/[\x00-\x1F\x80-\xFF]/', '', trim($data[0])));
            $nombre   = mysqli_real_escape_string($conexion, trim($data[1]));
            $apellido = mysqli_real_escape_string($conexion, trim($data[2]));
            $cargo    = isset($data[3]) ? mysqli_real_escape_string($conexion, trim($data[3])) : 'GENERAL';

            // Verificar si el DNI ya existe
            $check = "SELECT id FROM empleados WHERE dni = '$dni'";
            $res_check = mysqli_query($conexion, $check);

            if (mysqli_num_rows($res_check) == 0) {
                // INSERTAR NUEVO
                $sql = "INSERT INTO empleados (dni, nombre, apellido, cargo) 
                        VALUES ('$dni', '$nombre', '$apellido', '$cargo')";
                if (mysqli_query($conexion, $sql)) { $insertados++; } else { $errores++; }
            } else {
                // ACTUALIZAR EXISTENTE (Opcional, para no perder datos)
                $sql = "UPDATE empleados SET nombre='$nombre', apellido='$apellido', cargo='$cargo' WHERE dni='$dni'";
                if (mysqli_query($conexion, $sql)) { $actualizados++; }
            }
        }
        fclose($handle);

        header("Location: ../vistas/reportes.php?import_success=$insertados&updated=$actualizados&errors=$errores");
        exit;
    }
} else {
    header("Location: ../vistas/reportes.php");
    exit;
}