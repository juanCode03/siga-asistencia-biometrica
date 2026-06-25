<?php
include("../core/config/acceso_admin.php");

if (!$con) {
    error_log("Error de conexión: " . mysqli_connect_error());
    $_SESSION['status_message'] = "Error interno de la base de datos.";
    $_SESSION['status_type'] = "error";
    header("Location: ../views/horarios.php");
    exit();
}

// Consultar los horarios de la base de datos
// $horarios = [];
// $sql = "SELECT id_horario, hora_entrada, hora_salida FROM horarios ORDER BY hora_entrada, hora_salida ASC";
// $result = mysqli_query($con, $sql);
// if ($result && mysqli_num_rows($result) > 0) {
//     while ($row = mysqli_fetch_assoc($result)) {
//         $horarios[] = $row;
//     }
// }
include("../core/models/consultahorario.php");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Horarios</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheetwebsite icon" type="png" href="../assets/images/logo.jpg">
    <link rel="stylesheet" href="../assets/css/stylepanel.css">
    <link rel="stylesheet" href="../assets/css/horarios.css">
</head>

<body>
    <div id="status-message-container"></div>
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="fa fa-bars"></i>
    </button>

    <?php include("sidebar.php"); ?>

    <main class="dashboard">
        <h1>Horarios</h1>
        <div class="contenedor-tabla">
            <div class="acciones-horario">
                <button class="btn-crear" onclick="abrirModalNuevoHorario()">
                    <i class="fa fa-plus"></i> Nuevo
                </button>
            </div>
            <table class="horarios-table" id="tablaHorarios">
                <thead>
                    <tr>
                        <th>Hora de entrada</th>
                        <th>Hora de salida</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($horarios)): ?>
                        <?php foreach ($horarios as $row) : ?>
                            <tr>
                                <td><?= htmlspecialchars($row['hora_entrada']) ?></td>
                                <td><?= htmlspecialchars($row['hora_salida']) ?></td>
                                <td>
                                    <button class="btn-eliminar" onclick="eliminarHorario(<?= $row['id_horario'] ?>)">
                                        <i class="fa fa-trash"></i> Eliminar
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3">No hay horarios disponibles.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <!-- Modal para crear horario -->
        <div id="modalHorarioNuevo" class="modal-horario">
            <div class="modal-contenido">
                <span class="cerrar-modal" onclick="cerrarModalHorarioNuevo()">&times;</span>
                <h2>Nuevo horario</h2>
                <form id="formHorarioNuevo" onsubmit="guardarHorarioNuevo(event)" method="POST" action="../core/controllers/crear_horario.php">
                    <div class="modal-fila">
                        <label for="horaEntradaNuevo">Hora de entrada:</label>
                        <input type="time" id="horaEntradaNuevo" name="horaEntrada" required>
                    </div>
                    <div class="modal-fila">
                        <label for="horaSalidaNuevo">Hora de salida:</label>
                        <input type="time" id="horaSalidaNuevo" name="horaSalida" required>
                    </div>
                    <button type="submit" class="btn-crear">Guardar</button>
                </form>
            </div>
        </div>
    </main>
    <script src="../assets/js/menu.js"></script>
    <script src="../assets/js/horario.js"></script>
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
                }, 5000); // 5 segundos

                // 5. Limpiar las variables de sesión para que el mensaje no vuelva a aparecer
                <?php
                unset($_SESSION['status_message']);
                unset($_SESSION['status_type']);
                ?>
            }
        });
    </script>
</body>

</html>