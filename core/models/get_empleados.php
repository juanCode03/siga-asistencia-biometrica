<?php
// get_empleados.php

// Usar puente de conexión central
require_once __DIR__ . '/../../puente_conexion.php';

// Configura la cabecera para devolver un JSON y evitar cache
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');

if (!$conexion) {
    http_response_code(500);
    echo json_encode(["error" => "Error de conexión a la base de datos."]);
    exit();
}

// Obtiene el tipo de filtro desde la URL
$tipo = $_GET['tipo'] ?? '';
$empleados = [];
$sql = "";

switch ($tipo) {
    case 'atiempo_mes':
        $sql = "SELECT E.nombre_completo, A.fecha, MIN(A.hora_entrada) AS primera_entrada
                FROM asistencias A
                JOIN empleados E ON A.id_empleado = E.id_empleado
                WHERE A.tipo_registro = 'entrada'
                AND MONTH(A.fecha) = MONTH(CURDATE())
                AND YEAR(A.fecha) = YEAR(CURDATE())
                GROUP BY E.id_empleado
                HAVING MIN(A.hora_entrada) <= '09:00:00'
                ORDER BY MIN(A.hora_entrada) ASC";
        break;
    case 'atiempo_hoy':
        $sql = "SELECT E.nombre_completo, A.fecha, MIN(A.hora_entrada) AS primera_entrada
                FROM asistencias A
                JOIN empleados E ON A.id_empleado = E.id_empleado
                WHERE A.tipo_registro = 'entrada' AND A.fecha = CURDATE()
                GROUP BY E.id_empleado
                HAVING MIN(A.hora_entrada) <= '09:00:00'
                ORDER BY MIN(A.hora_entrada) ASC";
        break;
    case 'tarde_hoy':
        $sql = "SELECT E.nombre_completo, A.fecha, MIN(A.hora_entrada) AS primera_entrada
                FROM asistencias A
                JOIN empleados E ON A.id_empleado = E.id_empleado
                WHERE A.tipo_registro = 'entrada' AND A.fecha = CURDATE()
                GROUP BY E.id_empleado
                HAVING MIN(A.hora_entrada) > '09:00:00'
                ORDER BY MIN(A.hora_entrada) ASC";
        break;
    default:
        http_response_code(400);
        echo json_encode(["error" => "Tipo de filtro no válido."]);
        exit();
}

// ejecutar con la conexión estándar $conexion
$resultado = $conexion->query($sql);

if ($resultado) {
    while ($fila = $resultado->fetch_assoc()) {
        $empleados[] = $fila;
    }
    echo json_encode($empleados);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Error en la consulta: " . $conexion->error]);
}

$conexion->close();
