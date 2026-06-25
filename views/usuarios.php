<?php
include("../core/config/acceso_admin.php");
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheetwebsite icon" type="png" href="../assets/images/logo.jpg">
    <link rel="stylesheet" href="../assets/css/stylepanel.css">
    <link rel="stylesheet" href="../assets/css/usuarios.css">
</head>

<body>
    <div id="status-message-container"></div>
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="fa fa-bars"></i>
    </button>

    <?php include("sidebar.php"); ?>

    <main class="dashboard">
        <h1>Lista de usuarios del sistema</h1>
        <div class="contenedor-tabla">
            <div class="acciones-usuario">
                <button class="btn-nuevo" onclick="abrirModalNuevoUsuario()">
                    <i class="fa fa-plus"></i> Nuevo
                </button>
            </div>
            <table class="usuarios-table" id="tablaUsuarios">
                <thead>
                    <tr>
                        <th>Nombre Completo</th>
                        <th>Nombre Usuario</th>
                        <th>Rol</th>
                        <th>departamento</th>
                        <th>Fecha de Creación</th>
                        <th colspan="2">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php

                    $sql_usuarios = "SELECT
                            u.id_usuario,
                            u.nombre_completo,
                            u.nombre_usuario,
                            u.fecha_creacion,
                            r.nombre_rol,
                            r.id_rol,
                            d.id_departamento,
                            d.nombre_departamento
                        FROM
                            usuarios u
                        JOIN
                            roles r ON u.id_rol = r.id_rol
                        JOIN
                            departamentos d ON u.id_departamento = d.id_departamento
                        ORDER BY u.nombre_completo ASC";
                    $query_usuarios = mysqli_query($con, $sql_usuarios);
                    if (!$query_usuarios) {
                        error_log("Error al obtener empleados para la tabla: " . mysqli_error($con));
                        echo "<tr><td colspan='10'>Error al cargar los datos de los Usuarios.</td></tr>";
                    } else {
                        while ($row = mysqli_fetch_assoc($query_usuarios)) { // Usar mysqli_fetch_assoc por buena práctica
                    ?>
                            <tr>
                                <td><?= htmlspecialchars($row['nombre_completo']) ?></td>
                                <td><?= htmlspecialchars($row['nombre_usuario']) ?></td>
                                <td><?= htmlspecialchars($row['nombre_rol']) ?></td>
                                <td><?= htmlspecialchars($row['nombre_departamento']) ?></td>
                                <td><?= htmlspecialchars($row['fecha_creacion']) ?></td>
                                <td>
                                    <button class="btn-editar" onclick="modificarUsuario(this)" data-id-usuario="<?= htmlspecialchars($row['id_usuario']) ?>" data-nombre-completo="<?= htmlspecialchars($row['nombre_completo']) ?>" data-nombre-usuario="<?= htmlspecialchars($row['nombre_usuario']) ?>" data-id-rol="<?= htmlspecialchars($row['id_rol']) ?>" data-departamento="<?= htmlspecialchars($row['id_departamento']) ?>">
                                        <i class="fa fa-pen"></i> Modificar
                                    </button>
                                </td>
                                <td>
                                    <button class="btn-eliminar" onclick="eliminarUsuario(<?= htmlspecialchars($row['id_usuario']) ?>)">
                                        <i class="fa fa-trash"></i> Eliminar
                                    </button>
                                </td>
                            </tr>
                    <?php
                        }
                        mysqli_free_result($query_usuarios);
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <!-- Modal para crear/modificar usuario -->
        <div id="modalUsuario" class="modal-usuario">
            <div class="modal-contenido">
                <span class="cerrar-modal" onclick="cerrarModalUsuario()">&times;</span>
                <h2 id="tituloModalUsuario">Nuevo usuario</h2>

                <!-- Formulario para agregar Usuario -->
                <form id="formUsuario" action="../core/controllers/usuarios.php" method="post">
                    <input type="hidden" id="editIdUsuario" name="id_usuario_edit">
                    <div class="modal-fila">
                        <label for="usuarioId">Nombre Completo:</label>
                        <input type="text" id="nombreCompleto" name="nombreCompleto">
                    </div>
                    <div class="modal-fila">
                        <label for="usuarioNombre">Usuario:</label>
                        <input type="text" id="usuarioNombre" name="user" required>
                    </div>
                    <div class="modal-fila">
                        <label for="usuarioRol">Rol:</label>
                        <select name="user_rol" id="usuarioRol">
                            <option value="">Seleccione un Rol</option>
                            <?php
                            include("../core/models/consultauser.php");
                            foreach ($roles as $rol) {
                                echo '<option value="' . htmlspecialchars($rol['id_rol']) . '">' . htmlspecialchars($rol['nombre_rol']) . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="modal-fila">
                        <label for="usuarioDepartamento">Departamento:</label>
                        <select name="user_departamento" id="usuarioDepartamento">
                            <option value="">Seleccione un Departamento</option>
                            <?php
                            include("../core/models/consultadepartamento.php");
                            foreach ($departamentos as $departamento) {
                                echo '<option value="' . htmlspecialchars($departamento['id_departamento']) . '">' . htmlspecialchars($departamento['nombre_departamento']) . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="modal-fila">
                        <label for="password">Contraseña:</label>
                        <input type="password" name="password" id="password" placeholder="Dejar vacío para mantener la contraseña actual">
                    </div>
                    <div class="modal-fila" id="changePwdWrap" style="display:none; align-items: center;">
                        <label></label>
                        <div>
                            <input type="checkbox" id="changePwdCheckbox">
                            <label for="changePwdCheckbox"> Cambiar contraseña</label>
                        </div>
                    </div>
                    <div class="box-visible">
                        <input type="checkbox" id="visible">
                        <label for="visible"> Mostrar contraseña</label>
                    </div>
                    <button type="submit" class="btn-nuevo">Guardar</button>
                </form>
            </div>
        </div>
    </main>
    <script src="../assets/js/menu.js"></script>
    <script src="../assets/js/usuario.js"></script>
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