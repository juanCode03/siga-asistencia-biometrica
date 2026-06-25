<?php
session_start();
require_once __DIR__ . "/../puente_conexion.php";

// Permitir accesos para RRHH o Administrador (compatibilidad)
$allowed = false;
if (isset($_SESSION['user_rol'])) {
    $userRolId = intval($_SESSION['user_rol']);
    if ($userRolId === 1) { // id 1 = Administrador en el dump
        $allowed = true;
    } else {
        // Intentar obtener el nombre del rol desde la BD
        if (isset($conexion) && $conexion) {
            $rstmt = $conexion->prepare("SELECT nombre_rol FROM roles WHERE id_rol = ? LIMIT 1");
            if ($rstmt) {
                $rstmt->bind_param('i', $userRolId);
                $rstmt->execute();
                $rr = $rstmt->get_result();
                if ($rr && $rowr = $rr->fetch_assoc()) {
                    $nombreRol = strtolower(trim($rowr['nombre_rol']));
                    if (in_array($nombreRol, ['administrador', 'rrhh', 'jefe de departamento'])) {
                        $allowed = true;
                    }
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
    echo "<h2 style='color:red; font-family:Arial; padding:20px;'>⛔ Acceso denegado</h2>";
    exit();
}


//Funcion de registro
function registrarSimulacion($id_empleado, $tipo)
{
    global $conexion;
    date_default_timezone_set('America/Caracas');
    $fecha = date("Y-m-d");
    $hora = date("H:i:s");
    // Buscar ultimo marcaje
    $ultimo = null;
    $sql = "SELECT tipo_registro FROM asistencias WHERE id_empleado = ? AND fecha = ? ORDER BY id_asistencia DESC LIMIT 1";
    $stmt = $conexion->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('is', $id_empleado, $fecha);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $row = $res->fetch_assoc()) {
            $ultimo = strtolower($row['tipo_registro']);
        }
        $stmt->close();
    } else {
        return 'Error interno al preparar consulta (ultimo marcaje): ' . $conexion->error;
    }

    // Validaciones logicas
    if ($tipo === 'ENTRADA') {
        // Verificar existencia de ENTRADA para hoy (evitar duplicados)
        $chk = $conexion->prepare("SELECT COUNT(*) AS c FROM asistencias WHERE id_empleado = ? AND fecha = ? AND tipo_registro = 'entrada'");
        if ($chk) {
            $chk->bind_param('is', $id_empleado, $fecha);
            $chk->execute();
            $cres = $chk->get_result();
            $cnt = 0;
            if ($cres && $crow = $cres->fetch_assoc()) $cnt = intval($crow['c'] ?? 0);
            $chk->close();
            if ($cnt > 0) return 'Ya existe una ENTRADA registrada para este empleado en la fecha de hoy.';
        }
        if ($ultimo === 'entrada') {
            return "⚠ Ya existe una ENTRADA previa sin SALIDA. No puede registrar dos ENTRADAS seguidas.";
        }
        // Insertar entrada
        $ins = $conexion->prepare("INSERT INTO asistencias (id_empleado, fecha, hora_entrada, tipo_registro) VALUES (?, ?, ?, ?)");
        if (!$ins) return 'Error interno al preparar INSERT entrada: ' . $conexion->error;
        $tipo_bd = 'entrada';
        $ins->bind_param('isss', $id_empleado, $fecha, $hora, $tipo_bd);
        if ($ins->execute()) {
            $ins->close();
            return "✔ Marcaje ENTRADA registrado a las $hora.";
        }
        $err = $ins->error;
        $ins->close();
        return 'Error al insertar ENTRADA: ' . $err;
    } else { // SALIDA
        // Verificar existencia de SALIDA para hoy (evitar duplicados)
        $chk = $conexion->prepare("SELECT COUNT(*) AS c FROM asistencias WHERE id_empleado = ? AND fecha = ? AND tipo_registro = 'salida'");
        if ($chk) {
            $chk->bind_param('is', $id_empleado, $fecha);
            $chk->execute();
            $cres = $chk->get_result();
            $cnt = 0;
            if ($cres && $crow = $cres->fetch_assoc()) $cnt = intval($crow['c'] ?? 0);
            $chk->close();
            if ($cnt > 0) return 'Ya existe una SALIDA registrada para este empleado en la fecha de hoy.';
        }
        if ($ultimo !== 'entrada') {
            return 'No hay una ENTRADA previa registrada para hoy. No puede registrar SALIDA.';
        }
        // Insertar salida
        $ins = $conexion->prepare("INSERT INTO asistencias (id_empleado, fecha, hora_salida, tipo_registro) VALUES (?, ?, ?, ?)");
        if (!$ins) return 'Error interno al preparar INSERT salida: ' . $conexion->error;
        $tipo_bd = 'salida';
        $ins->bind_param('isss', $id_empleado, $fecha, $hora, $tipo_bd);
        if ($ins->execute()) {
            $ins->close();
            return "✔ Marcaje SALIDA registrado a las $hora.";
        }
        $err = $ins->error;
        $ins->close();
        return 'Error al insertar SALIDA: ' . $err;
    }
}

// Preparar empleados para la vista
$mensaje = "";
if (isset($_POST['accion']) && isset($_POST['empleado'])) {
    $mensaje = registrarSimulacion($_POST['empleado'], $_POST['accion']);
}

$empleados = [];
$empleados_error = '';
$res = $conexion->query("SELECT id_empleado AS id, nombre_completo FROM empleados ORDER BY nombre_completo ASC");
if ($res) {
    while ($r = $res->fetch_assoc()) $empleados[] = $r;
    $res->close();
} else {
    $empleados_error = $conexion->error;
}

require_once __DIR__ . '/simulador_view.php';
exit;
