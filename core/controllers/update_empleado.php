<?php
include("../proteger.php");


// Verificar si la conexión fue exitosa
if (!$con) {
    error_log("Error de conexión en editar_empleado.php: " . mysqli_connect_error());
    // En un entorno de producción, es mejor redirigir con un mensaje de error genérico
    header("Location: ../html/empleados.php?status=error&message=" . urlencode("Error de conexión a la base de datos."));
    exit();
}
$id_empleado_a_editar = $_GET['id_empleado'] ?? null; // Obtener el ID del empleado desde la URL

$empleado_data = null; // Inicializar a nulo
if ($id_empleado_a_editar && filter_var($id_empleado_a_editar, FILTER_VALIDATE_INT)) {
    $sql_empleado = "SELECT id_empleado, cedula, nombre_completo, id_cargo, id_departamento, id_horario, fecha_ingreso, contacto, estado FROM empleados WHERE id_empleado = ?";
    $stmt_empleado = $con->prepare($sql_empleado);

    if ($stmt_empleado === FALSE) {
        error_log("Error al preparar SELECT de empleado: " . $con->error);
        header("Location: ../../html/empleados.php?status=error&message=" . urlencode("Error al preparar la consulta de empleado."));
        exit();
    }

    $stmt_empleado->bind_param("i", $id_empleado_a_editar);
    $stmt_empleado->execute();
    $result_empleado = $stmt_empleado->get_result();

    if ($result_empleado && $result_empleado->num_rows > 0) {
        $empleado_data = $result_empleado->fetch_assoc();
    } else {
        header("Location: ../../html/empleados.php?status=error&message=" . urlencode("Empleado no encontrado."));
        exit();
    }
    $stmt_empleado->close();
} else {
    // Si no hay ID o el ID es inválido, redirigir
    header("Location: ../../html/empleados.php?status=error&message=" . urlencode("ID de empleado no especificado o inválido."));
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Empleado</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheetwebsite icon" type="png" href="../../img/logo.jpg">
    <link rel="stylesheet" href="../../css/stylepanel.css">
    <link rel="stylesheet" href="../../css/empleados.css">
</head>

<body>
    <div id="modalEmpleado" class="editar-empleado">
        <div class="modal-contenido">
            <h2>Modificar empleado</h2>

            <form id="formEmpleado" action="editar_empleado.php" method="post">
                <input type="hidden" name="id_empleado_edit" value="<?= htmlspecialchars($empleado_data['id_empleado']) ?>">
                <input type="hidden" name="action" value="edit">
                <div class="modal-fila">
                    <label for="nuevoId">Cédula:</label>
                    <input type="text" id="nuevoId" name="nuevoId" value="<?= htmlspecialchars($empleado_data['cedula']) ?>" required>
                </div>
                <div class="modal-fila">
                    <label for="nuevoNombre">Nombre y Apellido:</label>
                    <input type="text" id="nuevoNombre" name="nuevoNombre" value="<?= htmlspecialchars($empleado_data['nombre_completo']) ?>" required>
                </div>
                <div class="modal-fila">
                    <label for="id_cargo">Cargo:</label>
                    <select name="id_cargo" id="nuevoCargo" require>
                        <option value="">Seleccione un cargo</option>
                        <?php
                        include("../consultas/consultacargo.php");
                        foreach ($cargos as $cargo) {
                            $selected = ($empleado_data['id_cargo'] == $cargo['id_cargo']) ? 'selected' : '';
                            echo '<option value="' . htmlspecialchars($cargo['id_cargo']) . '" ' . $selected . '>' . htmlspecialchars($cargo['nombre_cargo']) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="modal-fila">
                    <label for="id_departamento">Departamento:</label>
                    <select name="id_departamento" id="departamento" require>
                        <option value="">Seleccione un departamento</option>
                        <?php
                        include("../consultas/consultadepartamento.php");
                        foreach ($departamentos as $depto) {
                            $selected = ($empleado_data['id_departamento'] == $depto['id_departamento']) ? 'selected' : '';
                            echo '<option value="' . htmlspecialchars($depto['id_departamento']) . '" ' . $selected . '>' . htmlspecialchars($depto['nombre_departamento']) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="modal-fila">
                    <label for="id_horario">Horario:</label>
                    <select name="id_horario" id="nuevoHorario" required>
                        <option value="">Selecciona un horario</option>
                        <?php
                        include("../consultas/consultahorario.php");
                        foreach ($horarios as $horario_item) {
                            $display_text = htmlspecialchars($horario_item['hora_entrada'] . ' - ' . $horario_item['hora_salida']);
                            $selected = ($empleado_data['id_horario'] == $horario_item['id_horario']) ? 'selected' : '';
                            echo '<option value="' . htmlspecialchars($horario_item['id_horario']) . '" ' . $selected . '>' . $display_text . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="modal-fila">
                    <label for="nuevoMiembroDesde">Miembro desde:</label>
                    <input type="date" id="nuevoMiembroDesde" name="miembrodesde" value="<?= htmlspecialchars($empleado_data['fecha_ingreso']) ?>" required>
                </div>
                <div class="modal-fila">
                    <label for="nuevoContacto">Contacto:</label>
                    <input type="text" id="nuevoContacto" name="contacto" value="<?= htmlspecialchars($empleado_data['contacto']) ?>" required>
                </div>
                <div class="modal-fila">
                    <label for="estado">Estado:</label>
                    <select name="estado" id="estado">
                        <option value="">Seleccione el estado del empleado</option>
                        <?php
                        $estados_validos = ['activo', 'inactivo'];
                        foreach ($estados_validos as $estado_opcion) {
                            $selected = ($empleado_data['estado'] == $estado_opcion) ? 'selected' : '';
                            echo '<option value="' . htmlspecialchars($estado_opcion) . '" ' . $selected . '>' . ucfirst($estado_opcion) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" class="btn-nuevo">Guardar Cambios</button>
            </form>
        </div>
    </div>
</body>

</html>
<?php
// CERRAR LA CONEXIÓN AL FINAL DEL SCRIPT
$con->close();
?>