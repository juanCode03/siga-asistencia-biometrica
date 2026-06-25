<?php
// Endpoint que devuelve estadísticas usadas en el dashboard
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');
require_once __DIR__ . '/../../puente_conexion.php';

// Logging de accesos para depuración
$logFile = __DIR__ . '/../../logs/simulador.log';
@file_put_contents($logFile, '['.date('Y-m-d H:i:s').'] ESTAD: request' . "\n", FILE_APPEND | LOCK_EX);

// Comprobar sesión y devolver 401 JSON si no está autenticado
if (session_status() === PHP_SESSION_NONE) session_start();
$auth_ok = false;
if (isset($_SESSION['user_rol']) || isset($_SESSION['rol'])) $auth_ok = true;
if (!$auth_ok) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized - sesión inválida o expirada']);
    @file_put_contents($logFile, '['.date('Y-m-d H:i:s').'] ESTAD: auth fail - 401' . "\n", FILE_APPEND | LOCK_EX);
    exit();
}

$out = [
    'total_empleados' => 0,
    'atiempo_mes' => 0,
    'atiempo_hoy' => 0,
    'tarde_hoy' => 0
];

if ($conexion) {
    // Total empleados
    $r = $conexion->query("SELECT COUNT(*) AS c FROM empleados");
    if ($r) { $f = $r->fetch_assoc(); $out['total_empleados'] = intval($f['c'] ?? 0); $r->free(); }

    // A tiempo mes (empleados con min entrada <= 09:00 this month)
    $sql = "SELECT COUNT(*) AS c FROM (
                SELECT A.id_empleado, MIN(A.hora_entrada) AS primera
                FROM asistencias A
                WHERE A.tipo_registro = 'entrada'
                AND MONTH(A.fecha) = MONTH(CURDATE())
                AND YEAR(A.fecha) = YEAR(CURDATE())
                GROUP BY A.id_empleado
                HAVING primera <= '09:00:00'
            ) x";
    $r = $conexion->query($sql);
    if ($r) { $f = $r->fetch_assoc(); $out['atiempo_mes'] = intval($f['c'] ?? 0); $r->free(); }

    // A tiempo hoy
    $sql = "SELECT COUNT(*) AS c FROM (
                SELECT A.id_empleado, MIN(A.hora_entrada) AS primera
                FROM asistencias A
                WHERE A.tipo_registro = 'entrada'
                AND A.fecha = CURDATE()
                GROUP BY A.id_empleado
                HAVING primera <= '09:00:00'
            ) x";
    $r = $conexion->query($sql);
    if ($r) { $f = $r->fetch_assoc(); $out['atiempo_hoy'] = intval($f['c'] ?? 0); $r->free(); }

    // Tarde hoy
    $sql = "SELECT COUNT(*) AS c FROM (
                SELECT A.id_empleado, MIN(A.hora_entrada) AS primera
                FROM asistencias A
                WHERE A.tipo_registro = 'entrada'
                AND A.fecha = CURDATE()
                GROUP BY A.id_empleado
                HAVING primera > '09:00:00'
            ) x";
    $r = $conexion->query($sql);
    if ($r) { $f = $r->fetch_assoc(); $out['tarde_hoy'] = intval($f['c'] ?? 0); $r->free(); }
}

echo json_encode($out);
if (isset($conexion) && $conexion) $conexion->close();
exit();
