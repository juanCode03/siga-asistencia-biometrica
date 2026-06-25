<?php
// Incluye el archivo que protege las páginas (asegúrate de que sea el correcto y que inicia la sesión)
// Se reubica la verificación de rol después de la sesión para evitar errores
include("../core/config/acceso_alls.php");


if (!$con) {
    // header("Location: ../views/index.php?status=error&message=" . urlencode("Error de base de datos."));
    $_SESSION['status_message'] = "Error interno de la base de datos.";
    $_SESSION['status_type'] = "error";
    header("Location: ../views/index.php");
    exit();
}

//Incluir los privilegios y obtener los empleados según el rol
// include("../php/privilegios.php");

// Incluir los archivos de consulta para los selects del formulario modal
include("../core/models/consultacargo.php");
include("../core/models/consultadepartamento.php");
include("../core/models/consultahorario.php");

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empleados</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheetwebsite icon" type="png" href="../assets/images/logo.jpg" />
    <link rel="stylesheet" href="../assets/css/stylepanel.css">
    <link rel="stylesheet" href="../assets/css/empleados.css">
</head>

<body>
    <div id="status-message-container"></div>
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="fa fa-bars"></i>
    </button>

    <?php include("sidebar.php"); ?>

    <main class="dashboard">
        <h1>Empleados</h1>
        <div class="contenedor-tabla">
            <div class="acciones-empleados">
                <?php if ($es_administrador): ?>
                    <button class="btn-nuevo" onclick="mostrarModalEmpleado()">
                        <i class="fa fa-plus"></i> Nuevo Empleado
                    </button>
                <?php endif; ?>
            </div>
            <div class="busqueda-empleados">
                <input type="text" id="buscarEmpleado" placeholder="Buscar empleado...">
                <button class="btn-buscar">
                    <i class="fa fa-search"></i>
                </button>
            </div>
            <?php include("../core/models/buscar_empleados.php"); ?>
        </div>
        <?php if ($es_administrador): ?>
            <div id="modalEmpleado" class="modal-empleado">
                <div class="modal-contenido">
                    <span class="cerrar-modal" onclick="cerrarModalEmpleado()">&times;</span>
                    <h2 id="tituloModalEmpleado">Nuevo empleado</h2>

                    <!-- Formulario para agregar empleado -->
                    <form id="formEmpleado" action="../core/controllers/empleados.php" method="post">
                        <input type="hidden" id="editIdEmpleado" name="id_empleado_edit">
                        <div class="modal-fila">
                            <label for="nuevoId">Cédula:</label>
                            <input type="text" id="cedula" name="nuevoId" required>
                        </div>
                        <div class="modal-fila">
                            <label for="nuevoNombre">Nombre y Apellido:</label>
                            <input type="text" id="nuevoNombre" name="nuevoNombre" required>
                        </div>
                        <div class="modal-fila">
                            <label for="id_cargo">Cargo:</label>
                            <select name="id_cargo" id="nuevoCargo" require>
                                <option value="">Seleccione un cargo</option>
                                <?php
                                foreach ($cargos as $cargo) {
                                    echo '<option value="' . htmlspecialchars($cargo['id_cargo']) . '">' . htmlspecialchars($cargo['nombre_cargo']) . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="modal-fila">
                            <label for="id_departamento">Departamento:</label>
                            <select name="id_departamento" id="departamento" require>
                                <option value="">Seleccione un departamento</option>
                                <?php
                                foreach ($departamentos as $depto) {
                                    echo '<option value="' . htmlspecialchars($depto['id_departamento']) . '">' . htmlspecialchars($depto['nombre_departamento']) . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="modal-fila">
                            <label for="id_horario">Horario:</label>
                            <select name="id_horario" id="nuevoHorario" required>
                                <option value="">Selecciona un horario</option>
                                <?php
                                foreach ($horarios as $horario_item) {
                                    echo '<option value="' . htmlspecialchars($horario_item['id_horario']) . '">' . htmlspecialchars($horario_item['hora_entrada']) . ' - ' . htmlspecialchars($horario_item['hora_salida']) . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="modal-fila">
                            <label for="nuevoMiembroDesde">Miembro desde:</label>
                            <input type="date" id="nuevoMiembroDesde" name="miembrodesde" required>
                        </div>
                        <div class="modal-fila">
                            <label for="nuevoContacto">Contacto:</label>
                            <input type="text" id="nuevoContacto" name="contacto" required>
                        </div>
                        <div class="modal-fila">
                            <label for="estado">Estado:</label>
                            <select name="estado" id="estado">
                                <option value="">Seleccione el estado del empleado</option>
                                <option value="activo">Activo</option>
                                <option value="inactivo">Inactivo</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-nuevo">Agregar</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </main>
    <script src="../assets/js/menu.js"></script>
    <script src="../assets/js/empleados.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Obtener la información de la sesión enviada por PHP
            const statusMessage = <?php echo json_encode($_SESSION['status_message'] ?? null); ?>;
            const statusType = <?php echo json_encode($_SESSION['status_type'] ?? null); ?>;

            const container = document.getElementById('status-message-container');

            if (statusMessage && container) {
                // 2. Crear el elemento del mensaje
                const messageDiv = document.createElement('div');
                messageDiv.textContent = statusMessage;
                messageDiv.classList.add('status-message', statusType);

                // 3. Insertar el mensaje en el contenedor
                container.appendChild(messageDiv);

                // 4. Opcional: Desvanecer el mensaje después de unos segundos
                setTimeout(() => {
                    messageDiv.style.opacity = '0';
                    setTimeout(() => messageDiv.remove(), 500); // Eliminar el elemento después de la transición
                }, 10000); // 5 segundos

                // 5. Limpiar las variables de sesión para que el mensaje no vuelva a aparecer
                // Esto lo puedes hacer en un script separado que se incluya en el head
                <?php
                unset($_SESSION['status_message']);
                unset($_SESSION['status_type']);
                ?>
            }
        });
    </script>
</body>

</html>