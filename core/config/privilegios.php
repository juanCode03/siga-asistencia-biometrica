<?php
// 1. Obtener el rol y el ID de departamento del usuario desde la sesión
// Asegúrate de que estos valores se guardan en el script de login
$user_rol = $_SESSION['user_rol'] ?? null;
$user_department_id = $_SESSION['user_departamento_id'] ?? null;
// Asumiendo que el ID de rol para el administrador es '1'
$es_administrador = ($user_rol == 1);


// 2. Construir la consulta SQL dinámicamente según el rol del usuario
$sql_empleados = "SELECT
    e.id_empleado,
    e.cedula,
    e.nombre_completo,
    c.nombre_cargo,
    c.id_cargo,
    d.nombre_departamento,
    d.id_departamento,
    h.hora_entrada,
    h.hora_salida,
    h.id_horario,
    e.fecha_ingreso,
    e.contacto,
    e.estado
FROM
    empleados AS e
LEFT JOIN
    cargos AS c ON e.id_cargo = c.id_cargo
LEFT JOIN
    departamentos AS d ON e.id_departamento = d.id_departamento
LEFT JOIN
    horarios AS h ON e.id_horario = h.id_horario";

// Si el usuario NO es un administrador, añadir la cláusula WHERE para filtrar por su departamento
if (!$es_administrador) {
    if (empty($user_department_id)) {
        // Si el usuario no tiene un departamento asignado, no se muestra nada
        // Podrías redirigir o mostrar un mensaje de error
        $empleados = [];
    } else {
        $sql_empleados .= " WHERE d.id_departamento = ?";
    }
}

// Ordenar los resultados
$sql_empleados .= " ORDER BY e.nombre_completo ASC";

$empleados = [];
// Solo proceder con la consulta si el usuario tiene un departamento (si no es administrador)
if ($es_administrador || !empty($user_department_id)) {
    $stmt_empleados = $con->prepare($sql_empleados);

    if ($stmt_empleados === FALSE) {
        error_log("Error al preparar SELECT de empleados: " . $con->error);
        echo "<tr><td colspan='10'>Error interno del servidor.</td></tr>";
    } else {
        // Vincular el parámetro si es necesario (cuando no es administrador)
        if (!$es_administrador) {
            $stmt_empleados->bind_param("i", $user_department_id);
        }

        // Ejecutar la consulta y obtener los resultados
        $stmt_empleados->execute();
        $result_empleados = $stmt_empleados->get_result();

        if ($result_empleados->num_rows > 0) {
            while ($row = $result_empleados->fetch_assoc()) {
                $empleados[] = $row;
            }
        }
        $stmt_empleados->close();
    }
}