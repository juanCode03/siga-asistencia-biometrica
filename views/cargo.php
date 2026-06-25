<?php
include "../core/config/acceso_admin.php";
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cargos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheetwebsite icon" type="png" href="../assets/images/logo.jpg">
    <link rel="stylesheet" href="../assets/css/stylepanel.css">
    <link rel="stylesheet" href="../assets/css/cargo.css">
</head>

<body>
    <div id="status-message-container"></div>
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="fa fa-bars"></i>
    </button>
    <?php include("sidebar.php"); ?>
    <main class="dashboard">
        <h1>Gestión de cargos</h1>
        <div class="contenedor-tabla">
            <div class="acciones-cargo">
                <button class="btn-nuevo" onclick="abrirModalNuevoCargo()">
                    <i class="fa fa-plus"></i> Nuevo
                </button>
            </div>
            <table class="cargo-table" id="tablaCargo">
                <thead>
                    <tr>
                        <th>Cargo</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql_cargos = "SELECT * FROM cargos ORDER BY nombre_cargo ASC";

                    $query_cargos = mysqli_query($con, $sql_cargos);
                    if (!$query_cargos) {
                        error_log("Error en la consulta: " . mysqli_error($con));
                        echo "<tr><td colspan='2'>Error al cargar los cargos.</td></tr>";
                    } else {
                        while ($row = mysqli_fetch_assoc($query_cargos)) {
                    ?>
                            <tr>
                                <td><?= htmlspecialchars($row['nombre_cargo']) ?></td>
                                <td>
                                    <button class="btn-eliminar" onclick="eliminarCargo(<?= htmlspecialchars($row['id_cargo']) ?>)">
                                        <i class="fa fa-trash"></i> Eliminar
                                    </button>
                                </td>
                            </tr>
                    <?php
                        }
                        mysqli_free_result($query_cargos);
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <!-- Modal para crear/modificar cargo -->
        <div id="modalCargo" class="modal-cargo">
            <div class="modal-contenido">
                <span class="cerrar-modal" onclick="cerrarModalCargo()">&times;</span>
                <h2 id="tituloModalCargo">Nuevo cargo</h2>

                <form id="formCargo" action="../core/controllers/agregar_cargo.php" method="POST">
                    <div class="modal-fila">
                        <label for="cargoCargo">Cargo:</label>
                        <input type="text" name="nombre_cargo" id="cargoCargo" required>
                    </div>
                    <button type="submit" class="btn-nuevo">Guardar</button>
                </form>
            </div>
        </div>
    </main>
    <script src="../assets/js/menu.js"></script>
    <script src="../assets/js/cargo.js"></script>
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