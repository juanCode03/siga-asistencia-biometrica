<?php
session_start();
include_once __DIR__ . '/../config/connection.php';

// Devuelve filas <tr>...</tr> para insertar en el tbody de la vista asistencia por empleado
// Acepta POST['consulta'] opcional para filtrar por cedula, nombre o contacto

if (!$con) {
    http_response_code(500);
    echo '<tr><td colspan="4">Error de conexión a la base de datos.</td></tr>';
    exit;
}

$user_rol = $_SESSION['user_rol'] ?? null;
$user_department_id = $_SESSION['user_departamento_id'] ?? null;
$es_administrador = ($user_rol == 1);

$consulta = $_POST['consulta'] ?? '';
$consulta = trim($consulta);

// Construir la consulta base
$sql = "SELECT e.id_empleado, e.cedula, e.nombre_completo, e.contacto, e.fecha_ingreso, e.id_departamento
        FROM empleados e
        LEFT JOIN departamentos d ON e.id_departamento = d.id_departamento";

$params = [];
$types = '';
$wheres = [];

if (!$es_administrador) {
    if (empty($user_department_id)) {
        // Sin departamento -> devolver vacío
        echo '<tr><td colspan="4">No se encontraron resultados.</td></tr>';
        exit;
    }
    $wheres[] = 'd.id_departamento = ?';
    $types .= 'i';
    $params[] = $user_department_id;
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
    error_log('buscar_asistenciaempleado prepare error: ' . $con->error);
    echo '<tr><td colspan="4">Error interno.</td></tr>';
    exit;
}

if (!empty($params)) {
    // bind_param requiere variables por referencia
    $bind_names = array();
    $bind_names[] = $types;
    for ($i = 0; $i < count($params); $i++) {
        $bind_name = 'bind' . $i;
        $$bind_name = $params[$i];
        $bind_names[] = &$$bind_name;
    }
    call_user_func_array(array($stmt, 'bind_param'), $bind_names);
}

$stmt->execute();
$result = $stmt->get_result();

$rows = '';
if ($result && $result->num_rows > 0) {
    while ($r = $result->fetch_assoc()) {
        $rows .= '<tr>';
        $rows .= '<td>' . htmlspecialchars($r['cedula']) . '</td>';
        $rows .= '<td>' . htmlspecialchars($r['nombre_completo']) . '</td>';
        $rows .= '<td>' . htmlspecialchars($r['contacto']) . '</td>';
        $rows .= '<td>' . '<button class="btn-reporte" onclick="mostrarHistorial(' . htmlspecialchars($r['id_empleado']) . ')">Ver Historial</button>' . '</td>';
        $rows .= '</tr>';
    }
} else {
    $rows = '<tr><td colspan="4">No se encontraron resultados.</td></tr>';
}

echo $rows;
$stmt->close();
