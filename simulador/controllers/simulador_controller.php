<?php
require_once __DIR__ . '/../models/simulador_model.php';

$logFile = __DIR__ . '/../../logs/simulador.log';
function sim_controller_log($msg) {
    global $logFile;
    @file_put_contents($logFile, '[' . date('Y-m-d H:i:s') . '] CONT: ' . $msg . "\n", FILE_APPEND | LOCK_EX);
}

// Helper: asegurar sesion y devolver JSON 401 si no esta autenticado
function controller_require_auth_json() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $allowed = false;
    if (isset($_SESSION['user_rol'])) {
        $userRolId = intval($_SESSION['user_rol']);
        if ($userRolId === 1) $allowed = true;
        else {
            //validar con la BD si existe puente
            global $conexion;
            if (isset($conexion) && $conexion) {
                $rstmt = $conexion->prepare("SELECT nombre_rol FROM roles WHERE id_rol = ? LIMIT 1");
                if ($rstmt) {
                    $rstmt->bind_param('i', $userRolId);
                    $rstmt->execute();
                    $rr = $rstmt->get_result();
                    if ($rr && $rowr = $rr->fetch_assoc()) {
                        $nombreRol = strtolower(trim($rowr['nombre_rol']));
                        if (in_array($nombreRol, ['administrador', 'rrhh', 'jefe de departamento'])) $allowed = true;
                    }
                    $rstmt->close();
                }
            }
        }
    }
    if (!$allowed && isset($_SESSION['rol'])) {
        $r = strtolower(trim($_SESSION['rol']));
        if (in_array($r, ['rrhh', 'administrador'])) $allowed = true;
    }
    if (!$allowed) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized - sesión inválida o expirada']);
        sim_controller_log('AUTH FAIL - returning 401 JSON');
        return false;
    }
    return true;
}

function controller_get_empleados() {
    return model_get_empleados();
}

function controller_handle_cargar_registros() {
    $rows = model_get_recent(10);
    header('Cache-Control: no-cache, no-store, must-revalidate');
    echo "<table class='live-table'><thead><tr><th>Hora</th><th>Empleado</th><th>Tipo</th><th>Fecha</th></tr></thead><tbody>";
    foreach ($rows as $r) {
        $hora = htmlspecialchars($r['hora'] ?? '');
        $fecha = htmlspecialchars($r['fecha'] ?? '');
        $tipo = strtolower($r['tipo_registro'] ?? '');
        $nombre = htmlspecialchars($r['nombre_completo'] ?? 'Sin nombre');
        $badge = ($tipo === 'entrada') ? "<span class='badge-entrada'>ENTRADA</span>" : "<span class='badge-salida'>SALIDA</span>";
        echo "<tr><td>{$hora}</td><td>{$nombre}</td><td>{$badge}</td><td class='small'>{$fecha}</td></tr>";
    }
    echo "</tbody></table>";
}

function controller_handle_grafico_registros() {
    header('Content-Type: application/json; charset=utf-8');
    $counts = model_get_counts();
    header('Cache-Control: no-cache, no-store, must-revalidate');
    sim_controller_log("GRAF: entradas={$counts['entradas']} salidas={$counts['salidas']}");
    echo json_encode(['entradas' => $counts['entradas'], 'salidas' => $counts['salidas']]);
}

function controller_handle_registrar_ajax() {
    session_start();
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-cache, no-store, must-revalidate');

    sim_controller_log('REQUEST registrar_ajax (controller) POST=' . json_encode($_POST));

   
   
    if (!controller_require_auth_json()) return;

    $id_empleado = isset($_POST['id_empleado']) ? intval($_POST['id_empleado']) : 0;
    $tipo = isset($_POST['tipo']) ? strtoupper(trim($_POST['tipo'])) : '';
    if ($id_empleado <= 0 || ($tipo !== 'ENTRADA' && $tipo !== 'SALIDA')) {
        echo json_encode(['status' => 'error', 'message' => 'Parámetros inválidos']);
        return;
    }

    date_default_timezone_set('America/Caracas');
    $date = date('Y-m-d');
    $time = date('H:i:s');

    $tipo_bd = ($tipo === 'ENTRADA') ? 'entrada' : 'salida';

    $ultimo = model_last_tipo_today($id_empleado, $date);
    $existsCount = model_exists_tipo_today($id_empleado, $date, $tipo_bd);

    if ($tipo === 'ENTRADA') {
        if ($existsCount > 0) { echo json_encode(['status' => 'error', 'message' => 'Ya existe una ENTRADA registrada para este empleado en la fecha de hoy.']); return; }
        if ($ultimo === 'entrada') { echo json_encode(['status' => 'error', 'message' => 'Ya existe una ENTRADA previa sin SALIDA.']); return; }
    } else {
        if ($existsCount > 0) { echo json_encode(['status' => 'error', 'message' => 'Ya existe una SALIDA registrada para este empleado en la fecha de hoy.']); return; }
        if ($ultimo !== 'entrada') { echo json_encode(['status' => 'error', 'message' => 'No hay ENTRADA previa para registrar SALIDA.']); return; }
    }

    $insRes = model_insert_marcaje($id_empleado, $date, $time, $tipo_bd);
    if (!$insRes['success']) {
        sim_controller_log('INSERT ERROR tipo=' . $tipo_bd . ' empleado=' . $id_empleado . ' error=' . $insRes['error']);
        echo json_encode(['status' => 'error', 'message' => 'Error al insertar: ' . $insRes['error']]);
        return;
    }
    $insert_id = $insRes['insert_id'];
    sim_controller_log('INSERT success id=' . $insert_id . ' tipo=' . $tipo_bd . ' empleado=' . $id_empleado);

    // Obtener nombre empleado
    global $conexion;
    $nombre = '';
    if ($conexion) {
        $re = $conexion->prepare("SELECT nombre_completo FROM empleados WHERE id_empleado = ? LIMIT 1");
        if ($re) {
            $re->bind_param('i', $id_empleado);
            $re->execute();
            $rres = $re->get_result();
            if ($rres && $rowe = $rres->fetch_assoc()) $nombre = $rowe['nombre_completo'];
            $re->close();
        }
    }

    $registro = [
        'id_asistencia' => $insert_id,
        'hora' => $time,
        'fecha' => $date,
        'tipo' => $tipo_bd,
        'nombre' => $nombre
    ];

    echo json_encode(['status' => 'success', 'message' => 'Marcaje registrado', 'registro' => $registro]);
    sim_controller_log('RESPONSE success registro=' . json_encode($registro));
}

    // Dispatcher: si este archivo es accedido directamente vía HTTP, despacha por acción
    if (php_sapi_name() !== 'cli' && realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'])) {
        $action = $_GET['action'] ?? $_POST['action'] ?? null;
        switch (strtolower((string)$action)) {
            case 'cargar':
            case 'cargar_registros':
                controller_handle_cargar_registros();
                break;
            case 'grafico':
            case 'grafico_registros':
                controller_handle_grafico_registros();
                break;
            case 'registrar':
            case 'registrar_ajax':
                controller_handle_registrar_ajax();
                break;
            default:
                http_response_code(400);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['status' => 'error', 'message' => 'Bad request - action missing or invalid']);
                break;
        }
        exit();
    }
