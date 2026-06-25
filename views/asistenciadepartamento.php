<?php
include("../core/config/acceso_admin.php");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asistencia por Departamento</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheetwebsite icon" type="png" href="../assets/images/logo.jpg">
    <link rel="stylesheet" href="../assets/css/stylepanel.css">
    <link rel="stylesheet" href="../assets/css/asistenciadepartamento.css">
</head>

<body>
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="fa fa-bars"></i>
    </button>
    <?php include("sidebar.php"); ?>
    <main class="dashboard">
        <h1>Asistencia por Departamento</h1>
        <div class="contenedor-tabla">
            <div class="filtros-asistencia">
                <select id="departamentoSelect">
                    <option value="">Seleccione un departamento</option>
                    <?php
                    include("../core/models/consultadepartamento.php");
                    foreach ($departamentos as $depto) {
                        echo '<option value="' . htmlspecialchars($depto['id_departamento']) . '">' . htmlspecialchars($depto['nombre_departamento']) . '</option>';
                    }
                    ?>
                </select>
                <input type="text" id="buscarDepartamento" placeholder="Buscar empleado...">
                <button class="btn-buscar" onclick="buscarAsistenciaDepartamento()">
                    <i class="fa fa-search"></i> Buscar
                </button>
            </div>
            <table class="asistenciadepartamento-table" id="tablaAsistenciaDepartamento">
                <thead>
                    <tr>
                        <th>Departamento</th>
                        <th>Cédula</th>
                        <th>Nombre y Apellido</th>
                        <th>Cargo</th>
                        <th>Teléfono</th>
                        <th>Hora de entrada</th>
                        <th>Hora de salida</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql_empleados = "SELECT
                                e.id_empleado,
                                e.cedula,
                                e.nombre_completo,
                                c.nombre_cargo,
                                d.nombre_departamento,
                                h.hora_entrada,
                                h.hora_salida,
                                e.fecha_ingreso,
                                e.contacto
                            FROM
                                empleados AS e
                            LEFT JOIN
                                cargos AS c ON e.id_cargo = c.id_cargo
                            LEFT JOIN
                                departamentos AS d ON e.id_departamento = d.id_departamento
                            LEFT JOIN
                                horarios AS h ON e.id_horario = h.id_horario
                            ORDER BY e.nombre_completo ASC";

                    $query_empleados = mysqli_query($con, $sql_empleados);
                    if (!$query_empleados) {
                        error_log("Error al obtener empleados para la tabla: " . mysqli_error($con));
                        echo "<tr><td colspan='10'>Error al cargar los datos de los empleados.</td></tr>";
                    } else {
                        while ($row = mysqli_fetch_assoc($query_empleados)) {
                    ?>
                            <tr>
                                <td><?= htmlspecialchars($row['nombre_departamento']) ?></td>
                                <td><?= htmlspecialchars($row['cedula']) ?></td>
                                <td><?= htmlspecialchars($row['nombre_completo']) ?></td>
                                <td><?= htmlspecialchars($row['nombre_cargo']) ?></td>
                                <td><?= htmlspecialchars($row['contacto']) ?></td>
                                <td><?= htmlspecialchars($row['hora_entrada']) ?></td>
                                <td><?= htmlspecialchars($row['hora_salida']) ?></td>
                            </tr>
                    <?php
                        }
                        mysqli_free_result($query_empleados); // Libera la memoria del resultado de los empleados
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
    <script src="../assets/js/menu.js"></script>
    <script src="../assets/js/asistenciadepartamento.js"></script>
</body>

</html>