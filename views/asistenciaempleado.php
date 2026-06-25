<?php
include("../core/config/acceso_alls.php");

if (!$con) {
    header("Location: ../html/index.php?status=error&message=" . urlencode("Error de base de datos."));
    exit();
}

// 1. Obtener el rol y el ID de departamento del usuario desde la sesión
// Asegúrate de que estos valores se guardan en el script de login
$user_rol = $_SESSION['user_rol'] ?? null;
$user_department_id = $_SESSION['user_departamento_id'] ?? null;
// Asumiendo que el ID de rol para el administrador es '1'
$es_administrador = ($user_rol == 1);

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
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asistencia por Empleado</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheetwebsite icon" type="png" href="../assets/images/logo.jpg">
    <link rel="stylesheet" href="../assets/css/stylepanel.css">
    <link rel="stylesheet" href="../assets/css/asistenciaempleado.css">
</head>

<body>
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="fa fa-bars"></i>
    </button>

    <?php include("sidebar.php"); ?>

    <main class="dashboard">
        <h1>Asistencia por Empleado</h1>
        <div class="contenedor-tabla">
            <div class="busqueda-asistenciaempleado" style="display: flex; justify-content: flex-end; align-items: center; margin-bottom: 10px; gap: 10px;">
                <input type="text" id="buscarAsistenciaEmpleado" placeholder="Buscar por cédula, nombre o teléfono...">
                <button class="btn-buscar" onclick="buscarAsistenciaEmpleado()">
                    <i class="fa fa-search"></i> Buscar
                </button>
            </div>
            <table class="asistenciaempleado-table" id="tablaAsistenciaEmpleado">
                <thead>
                    <tr>
                        <th>Cédula</th>
                        <th>Nombre y Apellido</th>
                        <th>Teléfono</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($empleados)): ?>
                        <?php foreach ($empleados as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['cedula']) ?></td>
                                <td><?= htmlspecialchars($row['nombre_completo']) ?></td>
                                <td><?= htmlspecialchars($row['contacto']) ?></td>
                                <td>
                                    <button class="btn-reporte" onclick="mostrarHistorial(<?= $row['id_empleado'] ?>)">Ver Historial</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">No se encontraron resultados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div id="modal-historial" class="modal">
            <div class="modal-content">
                <input type="hidden" name="id-empleado-historial" id="id-empleado-historial" value="">
                <span class="close-button" onclick="cerrarHistorial()">&times;</span>
                <h2 id="historial-titulo">Historial de Asistencia de <span id="nombre-empleado-historial"></span></h2>
                <div class="historial-seccion">
                    <h3>Asistencia de la semana</h3>
                    <div id="historial-semana-container">
                        <p>Cargando historial...</p>
                    </div>
                    <?php if ($es_administrador): ?>
                        <button class="btn-reporte" onclick="generarReporte('semana')">Generar Reporte Semanal</button>
                    <?php endif; ?>
                </div>
                        
                <hr style="border: 0; border-top: 1px solid #ccc; margin: 15px 0;">

                <div class="historial-seccion">
                    <h3>Asistencia del mes</h3>
                    <div id="historial-mes-container">
                        <p>Cargando historial...</p>
                    </div>
                </div>
                <?php if ($es_administrador): ?>
                    <button class="btn-reporte" onclick="generarReporte('mes')">Generar Reporte Mensual</button>
                <?php endif; ?>
            </div>
    </main>
    <script src="../assets/js/menu.js"></script>
    <script src="../assets/js/asistenciaempleados.js"></script>
</body>

</html>