<?php
// get_historial_asistencia.php
include("../config/acceso_alls.php");
header('Content-Type: application/json');

if (!$con) {
    http_response_code(500);
    echo json_encode(["error" => "Error de conexión a la base de datos."]);
    exit();
}

$id_empleado = $_GET['id_empleado'] ?? null;
$periodo = $_GET['periodo'] ?? 'semana'; // 'semana' es el valor por defecto
$historial = [];
$sql = "";

if (!$id_empleado) {
    http_response_code(400);
    echo json_encode(["error" => "ID de empleado no proporcionado."]);
    exit();
}

// Determinar el filtro SQL según el periodo solicitado
switch ($periodo) {
    case 'semana':
        $sql = "SELECT fecha, hora_entrada, hora_salida
                FROM asistencias
                WHERE id_empleado = ? AND YEARWEEK(fecha) = YEARWEEK(CURDATE())
                ORDER BY fecha DESC";
        break;
    case 'mes':
        $sql = "SELECT fecha, hora_entrada, hora_salida
                FROM asistencias
                WHERE id_empleado = ? AND MONTH(fecha) = MONTH(CURDATE()) AND YEAR(fecha) = YEAR(CURDATE())
                ORDER BY fecha DESC";
        break;
    default:
        http_response_code(400);
        echo json_encode(["error" => "Período no válido."]);
        exit();
}
    
$stmt = mysqli_prepare($con, $sql);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $id_empleado);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    while ($fila = mysqli_fetch_assoc($resultado)) {
        $historial[] = $fila;
    }

    mysqli_stmt_close($stmt);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Error al preparar la consulta SQL."]);
    exit();
}

echo json_encode($historial);
mysqli_close($con);
?>