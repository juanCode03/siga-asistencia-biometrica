<?php
// Model: funciones de acceso a datos para el simulador
require_once __DIR__ . '/../../puente_conexion.php';

$logFile = __DIR__ . '/../../logs/simulador.log';
function sim_model_log($msg) {
    global $logFile;
    @file_put_contents($logFile, '[' . date('Y-m-d H:i:s') . '] MODEL: ' . $msg . "\n", FILE_APPEND | LOCK_EX);
}

function model_get_empleados() {
    global $conexion;
    $out = [];
    if (!$conexion) return $out;
    $sql = "SELECT id_empleado AS id, nombre_completo FROM empleados ORDER BY nombre_completo ASC";
    $q = $conexion->query($sql);
    if ($q) {
        while ($r = $q->fetch_assoc()) $out[] = $r;
        $q->close();
    } else {
        sim_model_log('get_empleados failed: ' . $conexion->error);
    }
    return $out;
}

function model_get_recent($limit = 10) {
    global $conexion;
    $rows = [];
    if (!$conexion) return $rows;
    $sql = "SELECT COALESCE(a.hora_entrada, a.hora_salida) AS hora, a.fecha, a.tipo_registro, e.nombre_completo
        FROM asistencias a
        LEFT JOIN empleados e ON e.id_empleado = a.id_empleado
        ORDER BY a.id_asistencia DESC LIMIT ?";
    $stmt = $conexion->prepare($sql);
    if (!$stmt) {
        sim_model_log('model_get_recent prepare failed: ' . $conexion->error);
        return $rows;
    }
    $stmt->bind_param('i', $limit);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    $stmt->close();
    return $rows;
}

function model_get_counts() {
    global $conexion;
    $out = ['entradas' => 0, 'salidas' => 0];
    if (!$conexion) return $out;
    $e = $conexion->query("SELECT COUNT(*) AS t FROM asistencias WHERE tipo_registro='entrada'");
    $s = $conexion->query("SELECT COUNT(*) AS t FROM asistencias WHERE tipo_registro='salida'");
    if ($e) { $fe = $e->fetch_assoc(); $out['entradas'] = intval($fe['t'] ?? 0); }
    else sim_model_log('count entradas failed: ' . $conexion->error);
    if ($s) { $fs = $s->fetch_assoc(); $out['salidas'] = intval($fs['t'] ?? 0); }
    else sim_model_log('count salidas failed: ' . $conexion->error);
    return $out;
}

function model_last_tipo_today($id_empleado, $date) {
    global $conexion;
    if (!$conexion) return null;
    $stmt = $conexion->prepare("SELECT tipo_registro FROM asistencias WHERE id_empleado = ? AND fecha = ? ORDER BY id_asistencia DESC LIMIT 1");
    if (!$stmt) return null;
    $stmt->bind_param('is', $id_empleado, $date);
    $stmt->execute();
    $res = $stmt->get_result();
    $tipo = null;
    if ($res && $row = $res->fetch_assoc()) $tipo = strtolower($row['tipo_registro']);
    $stmt->close();
    return $tipo;
}

function model_exists_tipo_today($id_empleado, $date, $tipo) {
    global $conexion;
    if (!$conexion) return 0;
    $stmt = $conexion->prepare("SELECT COUNT(*) AS c FROM asistencias WHERE id_empleado = ? AND fecha = ? AND tipo_registro = ?");
    if (!$stmt) return 0;
    $stmt->bind_param('iss', $id_empleado, $date, $tipo);
    $stmt->execute();
    $res = $stmt->get_result();
    $c = 0;
    if ($res && $row = $res->fetch_assoc()) $c = intval($row['c'] ?? 0);
    $stmt->close();
    return $c;
}

function model_insert_marcaje($id_empleado, $date, $time, $tipo_bd) {
    global $conexion;
    if (!$conexion) return ['success' => false, 'error' => 'No DB connection'];
    // Insert con columnas hora_entrada / hora_salida según tipo
    $ins = $conexion->prepare("INSERT INTO asistencias (id_empleado, fecha, hora_entrada, hora_salida, tipo_registro) VALUES (?, ?, ?, ?, ?)");
    if (!$ins) return ['success' => false, 'error' => $conexion->error];
    $hora_entrada = ($tipo_bd === 'entrada') ? $time : null;
    $hora_salida = ($tipo_bd === 'salida') ? $time : null;
    $ins->bind_param('issss', $id_empleado, $date, $hora_entrada, $hora_salida, $tipo_bd);
    if (!$ins->execute()) { $err = $ins->error; $ins->close(); return ['success' => false, 'error' => $err]; }
    $insert_id = $conexion->insert_id;
    $ins->close();
    return ['success' => true, 'insert_id' => $insert_id];
}
