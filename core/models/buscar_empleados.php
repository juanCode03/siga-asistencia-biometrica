<?php

// Muestra una tabla con empleados (puede usarse por include en views/empleados.php)

$salida = '';

// Usar la conexión estándar $con (viene desde includes como acceso_alls.php)
if (!isset($con) || !$con) {
    // Intentar incluir connection.php si no existe
    $connPath = __DIR__ . '/../config/connection.php';
    if (file_exists($connPath)) include_once $connPath;
}

if (!isset($con) || !$con) {
    echo "<p class='no-hay-datos'>Error de conexión a la base de datos.</p>";
    return;
}
// Preparar consulta base: unir cargos, departamentos y horarios para obtener nombres
$query = "SELECT e.id_empleado,
                 e.cedula,
                 e.nombre_completo,
                 e.id_cargo,
                 c.nombre_cargo,
                 e.id_departamento,
                 d.nombre_departamento,
                 e.id_horario,
                 CONCAT(IFNULL(h.hora_entrada,''), ' - ', IFNULL(h.hora_salida,'')) AS horario,
                 e.contacto,
                 e.estado,
                 e.fecha_ingreso
          FROM empleados e
          LEFT JOIN cargos c ON e.id_cargo = c.id_cargo
          LEFT JOIN departamentos d ON e.id_departamento = d.id_departamento
          LEFT JOIN horarios h ON e.id_horario = h.id_horario
          ORDER BY e.nombre_completo ASC";

// Si viene búsqueda por POST
if (!empty($_POST['consulta'])) {
    $q = mysqli_real_escape_string($con, $_POST['consulta']);
    $query = "SELECT e.id_empleado,
                     e.cedula,
                     e.nombre_completo,
                     e.id_cargo,
                     c.nombre_cargo,
                     e.id_departamento,
                     d.nombre_departamento,
                     e.id_horario,
                     CONCAT(IFNULL(h.hora_entrada,''), ' - ', IFNULL(h.hora_salida,'')) AS horario,
                     e.contacto,
                     e.estado,
                     e.fecha_ingreso
              FROM empleados e
              LEFT JOIN cargos c ON e.id_cargo = c.id_cargo
              LEFT JOIN departamentos d ON e.id_departamento = d.id_departamento
              LEFT JOIN horarios h ON e.id_horario = h.id_horario
              WHERE e.cedula LIKE '%$q%' OR e.nombre_completo LIKE '%$q%'
              ORDER BY e.nombre_completo ASC";
}

$resultado = mysqli_query($con, $query);
if ($resultado === false) {
    error_log('buscar_empleados query error: ' . mysqli_error($con));
    echo "<p class='no-hay-datos'>Error al cargar empleados.</p>";
    return;
}

// Construir sólo las filas (tbody)
$rows = '';
if (mysqli_num_rows($resultado) > 0) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $rows .= '<tr>';
        $rows .= '<td>' . htmlspecialchars($fila['cedula']) . '</td>';
        $rows .= '<td>' . htmlspecialchars($fila['nombre_completo']) . '</td>';
        // Mostrar los nombres en lugar de los IDs
        $rows .= '<td>' . htmlspecialchars($fila['nombre_cargo'] ?? '') . '</td>';
        $rows .= '<td>' . htmlspecialchars($fila['nombre_departamento'] ?? '') . '</td>';
        $rows .= '<td>' . htmlspecialchars($fila['horario'] ?? '') . '</td>';
        $rows .= '<td>' . htmlspecialchars($fila['fecha_ingreso'] ?? '') . '</td>';
        $rows .= '<td>' . htmlspecialchars($fila['contacto']) . '</td>';
        $rows .= '<td>' . htmlspecialchars($fila['estado']) . '</td>';
        $rows .= '<td>';
        $rows .= '<button class="btn-editar" onclick="modificarEmpleado(this)" '
            . 'data-id-empleado="' . htmlspecialchars($fila['id_empleado']) . '" '
            . 'data-cedula="' . htmlspecialchars($fila['cedula']) . '" '
            . 'data-nombre-completo="' . htmlspecialchars($fila['nombre_completo']) . '" '
            . 'data-id-cargo="' . htmlspecialchars($fila['id_cargo']) . '" '
            . 'data-id-departamento="' . htmlspecialchars($fila['id_departamento']) . '" '
            . 'data-id-horario="' . htmlspecialchars($fila['id_horario']) . '" '
            . 'data-fecha-ingreso="' . htmlspecialchars($fila['fecha_ingreso'] ?? '') . '" '
            . 'data-contacto="' . htmlspecialchars($fila['contacto']) . '" '
            . 'data-estado="' . htmlspecialchars($fila['estado']) . '">'
            . '<i class="fa fa-pen"></i> Modificar</button>';
        $rows .= '</td>';
        $rows .= '<td>';
        $rows .= '<button class="btn-eliminar" onclick="eliminarEmpleado(' . htmlspecialchars($fila['id_empleado']) . ')">'
            . '<i class="fa fa-trash"></i> Eliminar</button>';
        $rows .= '</td>';
        $rows .= '</tr>';
    }
} else {
    // fila única indicando que no hay datos (colspan 10)
    $rows .= '<tr><td colspan="10">No se encontraron empleados.</td></tr>';
}

// Detectar petición AJAX (fetch / jQuery) y devolver sólo las filas para insertar en el tbody
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
if ($isAjax) {
    echo $rows;
    return;
}

// Si no es AJAX, construir la tabla completa
$salida .= "<table class='empleados-table' id='tablaEmpleados'>
                    <thead>
                        <tr>
                            <th>Cédula</th>
                            <th>Nombre Completo</th>
                            <th>Cargo</th>
                            <th>Departamento</th>
                            <th>Horario</th>
                            <th>Miembro desde</th>
                            <th>Contacto</th>
                            <th>Estado</th>
                            <th colspan='2'>Acción</th>
                        </tr>
                    </thead>
                    <tbody>" . $rows . "</tbody></table>";

echo $salida;
