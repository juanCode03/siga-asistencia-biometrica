<?php
// Puente de conexion

$archivo_canonical = __DIR__ . '/core/config/connection.php';

if (file_exists($archivo_canonical)) {
    require_once $archivo_canonical;
    if (isset($con)) {
        $conexion = $con;
    }
} else {
    // Ruta alternativa por compatibilidad con instalaciones antiguas
    $archivo_alternativo = __DIR__ . '/php/connection.php';
    if (file_exists($archivo_alternativo)) {
        require_once $archivo_alternativo;
        if (isset($con)) {
            $conexion = $con;
        }
    }
}

// Si no se obtuvo conexion, crear una de emergencia con parametros por defecto
if (!isset($conexion) || !$conexion) {
    $conexion = new mysqli('localhost', 'root', '', 'corpoguaica_asistencia');
    if ($conexion->connect_error) {
        die('Error al conectar con la base de datos: ' . $conexion->connect_error);
    }
}

// Forzar uso de UTF-8
mysqli_set_charset($conexion, 'utf8');

