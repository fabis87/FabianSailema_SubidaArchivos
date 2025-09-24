<?php
// Script para procesar la carga y lectura de archivos
// Autor: Sistema de Archivos PHP
// Fecha: 2024

// Configuración
$directorio_subida = "archivos_subidos/";
$tamaño_maximo = 5 * 1024 * 1024; // 5MB en bytes
$extensiones_permitidas = array('csv', 'txt');

// Crear directorio si no existe
if (!file_exists($directorio_subida)) {
    mkdir($directorio_subida, 0777, true);
}

// Función para mostrar errores
function mostrar_error($mensaje) {
    echo "<div style='background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 20px;'>";
    echo "<strong>❌ Error:</strong> " . $mensaje;
    echo "</div>";
}

// Función para mostrar éxito
function mostrar_exito($mensaje) {
    echo "<div style='background-color: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 20px;'>";
    echo "<strong>✅ Éxito:</strong> " . $mensaje;
    echo "</div>";
}

// Función para leer archivo CSV
function leer_csv($ruta_archivo) {
    $contenido = array();
    
    if (($handle = fopen($ruta_archivo, "r")) !== FALSE) {
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $contenido[] = $data;
        }
        fclose($handle);
    }
    
    return $contenido;
}

// Función para leer archivo TXT
function leer_txt($ruta_archivo) {
    return file($ruta_archivo, FILE_IGNORE_NEW_LINES);
}

// Función para mostrar contenido CSV en tabla
function mostrar_csv_tabla($datos) {
    if (empty($datos)) return;
    
    echo "<h3>📊 Contenido del archivo CSV:</h3>";
    echo "<table style='width: 100%; border-collapse: collapse; margin: 20px;'>";
    
    // Encabezados
    echo "<tr style='background-color: #007bff; color: white;'>";
    foreach ($datos[0] as $encabezado) {
        echo "<th style='padding: 10px; border: 1px solid #ddd;'>" . htmlspecialchars($encabezado) . "</th>";
    }
    echo "</tr>";
    
    // Datos
    for ($i = 1; $i < count($datos); $i++) {
        echo "<tr>";
        foreach ($datos[$i] as $celda) {
            echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . htmlspecialchars($celda) . "</td>";
        }
        echo "</tr>";
    }
    
    echo "</table>";
    echo "<p><strong>Total de registros:</strong> " . (count($datos) - 1) . "</p>";
}

// Función para mostrar contenido TXT
function mostrar_txt($lineas) {
    echo "<h3>📄 Contenido del archivo TXT:</h3>";
    echo "<div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px; border-left: 4px solid #007bff;'>";
    
    foreach ($lineas as $numero => $linea) {
        echo "<div style='margin-bottom: 5px;'>";
        echo "<span style='color: #666; font-weight: bold;'>" . ($numero + 1) . ":</span> ";
        echo htmlspecialchars($linea);
        echo "</div>";
    }
    
    echo "</div>";
    echo "<p><strong>Total de líneas:</strong> " . count($lineas) . "</p>";
}

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["archivo"])) {
    
    $archivo = $_FILES["archivo"];
    
    // Verificar si hay errores en la subida
    if ($archivo["error"] !== UPLOAD_ERR_OK) {
        mostrar_error("Error al subir el archivo. Código de error: " . $archivo["error"]);
        exit;
    }
    
    // Verificar tamaño del archivo
    if ($archivo["size"] > $tamaño_maximo) {
        mostrar_error("El archivo es demasiado grande. Tamaño máximo: 5MB");
        exit;
    }
    
    // Obtener información del archivo
    $nombre_original = $archivo["name"];
    $tipo_archivo = $archivo["type"];
    $tamaño_archivo = $archivo["size"];
    $extension = strtolower(pathinfo($nombre_original, PATHINFO_EXTENSION));
    
    // Verificar extensión
    if (!in_array($extension, $extensiones_permitidas)) {
        mostrar_error("Tipo de archivo no permitido. Solo se permiten archivos CSV y TXT.");
        exit;
    }
    
    // Generar nombre único para el archivo
    $nombre_unico = uniqid() . "_" . $nombre_original;
    $ruta_destino = $directorio_subida . $nombre_unico;
    
    // Mover archivo subido
    if (move_uploaded_file($archivo["tmp_name"], $ruta_destino)) {
        mostrar_exito("Archivo subido correctamente: " . $nombre_original);
        
        // Mostrar información del archivo
        echo "<div style='background-color: #e7f3ff; padding: 15px; border-radius: 5px; margin: 20px;'>";
        echo "<h3>📋 Información del archivo:</h3>";
        echo "<ul>";
        echo "<li><strong>Nombre:</strong> " . htmlspecialchars($nombre_original) . "</li>";
        echo "<li><strong>Tipo:</strong> " . htmlspecialchars($tipo_archivo) . "</li>";
        echo "<li><strong>Tamaño:</strong> " . number_format($tamaño_archivo / 1024, 2) . " KB</li>";
        echo "<li><strong>Extensión:</strong> " . strtoupper($extension) . "</li>";
        echo "<li><strong>Ubicación:</strong> " . htmlspecialchars($ruta_destino) . "</li>";
        echo "</ul>";
        echo "</div>";
        
        // Leer y mostrar contenido según el tipo
        if ($extension === 'csv') {
            $datos_csv = leer_csv($ruta_destino);
            if (!empty($datos_csv)) {
                mostrar_csv_tabla($datos_csv);
            } else {
                mostrar_error("No se pudo leer el archivo CSV o está vacío.");
            }
        } elseif ($extension === 'txt') {
            $lineas_txt = leer_txt($ruta_destino);
            if (!empty($lineas_txt)) {
                mostrar_txt($lineas_txt);
            } else {
                mostrar_error("No se pudo leer el archivo TXT o está vacío.");
            }
        }
        
    } else {
        mostrar_error("Error al mover el archivo al directorio de destino.");
    }
    
} else {
    mostrar_error("No se ha enviado ningún archivo.");
}

// Botón para volver
echo "<div style='text-align: center; margin: 30px;'>";
echo "<a href='index.html' style='background-color: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>";
echo "🔙 Volver al formulario";
echo "</a>";
echo "</div>";
?>
