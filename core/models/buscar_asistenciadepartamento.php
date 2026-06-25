<?php
// Endpoint AJAX para buscar asistencias por departamento/empleado
session_start();
include_once __DIR__ . '/../config/connection.php';

if (!$con) {
    http_response_code(500);
    echo '<tr><td colspan="7">Error de conexión a la base de datos.</td></tr>';
    exit;
}

$departamento = isset($_POST['departamento']) ? trim($_POST['departamento']) : '';
$consulta = isset($_POST['consulta']) ? trim($_POST['consulta']) : '';

// Construir consulta con joins para mostrar nombre de departamento, cargo, horario
$sql = "SELECT e.id_empleado, d.nombre_departamento, e.cedula, e.nombre_completo, c.nombre_cargo, e.contacto, IFNULL(h.hora_entrada,'') as hora_entrada, IFNULL(h.hora_salida,'') as hora_salida
        FROM empleados e
        LEFT JOIN departamentos d ON e.id_departamento = d.id_departamento
        LEFT JOIN cargos c ON e.id_cargo = c.id_cargo
        LEFT JOIN horarios h ON e.id_horario = h.id_horario";

$wheres = [];
$params = [];
$types = '';

if ($departamento !== '') {
    $wheres[] = 'e.id_departamento = ?';
    $types .= 'i';
    $params[] = (int)$departamento;
}

if ($consulta !== '') {
    $wheres[] = "(e.cedula LIKE ? OR e.nombre_completo LIKE ? OR e.contacto LIKE ? )";
    $types .= 'sss';
    $like = '%' . $consulta . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

if (!empty($wheres)) {
    $sql .= ' WHERE ' . implode(' AND ', $wheres);
}

$sql .= ' ORDER BY e.nombre_completo ASC';

$stmt = $con->prepare($sql);
if ($stmt === false) {
    error_log('buscar_asistenciadepartamento prepare error: ' . $con->error);
    echo '<tr><td colspan="7">Error interno.</td></tr>';
    exit;
}

if (!empty($params)) {
    // bind_param requiere referencias
    $bind_names = array();
    $bind_names[] = $types;
    for ($i = 0; $i < count($params); $i++) {
        $bind_name = 'param' . $i;
        $$bind_name = $params[$i];
        $bind_names[] = &$$bind_name;
    }
    call_user_func_array(array($stmt, 'bind_param'), $bind_names);
}

$stmt->execute();
$res = $stmt->get_result();

$output = '';
if ($res && $res->num_rows > 0) {
    while ($r = $res->fetch_assoc()) {
        $output .= '<tr>';
        $output .= '<td>' . htmlspecialchars($r['nombre_departamento']) . '</td>';
        $output .= '<td>' . htmlspecialchars($r['cedula']) . '</td>';
        $output .= '<td>' . htmlspecialchars($r['nombre_completo']) . '</td>';
        $output .= '<td>' . htmlspecialchars($r['nombre_cargo']) . '</td>';
        $output .= '<td>' . htmlspecialchars($r['contacto']) . '</td>';
        $output .= '<td>' . htmlspecialchars($r['hora_entrada']) . '</td>';
        $output .= '<td>' . htmlspecialchars($r['hora_salida']) . '</td>';
        $output .= '</tr>';
    }
} else {
    $output = '<tr><td colspan="7">No se encontraron resultados.</td></tr>';
}

echo $output;
$stmt->close();
