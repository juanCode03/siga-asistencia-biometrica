<?php
include("../core/config/acceso_alls.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Usuario</title>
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
    <?php include('../core/models/get_user_profile.php'); ?>

    <main class="dashboard">
        <h1><?= htmlspecialchars($profile['nombre_usuario'] ?? 'Usuario') ?></h1>

        <div class="contenedor-tabla">
            <!-- Aquí puedes agregar más detalles del perfil y opciones de edición -->
            <div>

                <div class="info">
                    <strong>Nombre Completo:</strong> <?= htmlspecialchars($profile['nombre_completo'] ?? '') ?>
                    <strong>Nombre de Usuario:</strong> <?= htmlspecialchars($profile['nombre_usuario'] ?? '') ?>
                </div>
                <div class="info">
                    <strong>Rol:</strong> <?= htmlspecialchars($profile['rol'] ?? '') ?>
                    <strong>Departamento:</strong> <?= htmlspecialchars($profile['departamento'] ?? '') ?>
                    <strong>Fecha de Creación:</strong> <?= htmlspecialchars($profile['fecha_creacion'] ?? '') ?>
                </div>
            </div>
            <div>
                <button class="btn-nuevo" id="btnOpenChangePwd">
                    <i class="fa fa-key"></i> Cambiar Contraseña
                </button>
                <button class="btn-nuevo" id="btnOpenEditProfile">
                    <i class="fa fa-edit "></i> Editar Perfil
                </button>
            </div>
        </div>
    </main>
    <!-- Modal: Editar Perfil -->
    <div id="modalEditProfile" class="modal-usuario">
        <div class="modal-contenido">
            <span class="cerrar-modal" id="closeEditProfile">&times;</span>
            <h2>Editar Perfil</h2>
            <form id="formEditProfile" action="../core/controllers/update_profile.php" method="post">
                <div class="modal-fila">
                    <label for="profileNombreCompleto">Nombre Completo:</label>
                    <input type="text" id="profileNombreCompleto" name="nombreCompleto" required>
                </div>
                <div class="modal-fila">
                    <label for="profileUsuario">Nombre de Usuario:</label>
                    <input type="text" id="profileUsuario" name="user" required>
                </div>
                <input type="hidden" name="_csrf" value="">
                <button type="submit" class="btn-nuevo">Guardar cambios</button>
            </form>
        </div>
    </div>

    <!-- Modal: Cambiar Contraseña -->
    <div id="modalChangePwd" class="modal-usuario">
        <div class="modal-contenido">
            <span class="cerrar-modal" id="closeChangePwd">&times;</span>
            <h2>Cambiar Contraseña</h2>
            <form id="formChangePwd" action="../core/controllers/change_password.php" method="post">
                <div class="modal-fila">
                    <label for="currentPassword">Contraseña actual:</label>
                    <input type="password" id="currentPassword" name="current_password" required>
                </div>
                <div class="modal-fila">
                    <label for="newPassword">Nueva contraseña:</label>
                    <input type="password" id="newPassword" name="new_password" required>
                </div>
                <div class="modal-fila">
                    <label for="confirmPassword">Confirmar nueva contraseña:</label>
                    <input type="password" id="confirmPassword" name="confirm_password" required>
                </div>
                <div class="box-visible" style="margin-top:6px;">
                    <input type="checkbox" id="showPwdProfile">
                    <label for="showPwdProfile"> Mostrar contraseña</label>
                </div>
                <button type="submit" class="btn-nuevo">Cambiar contraseña</button>
            </form>
        </div>
    </div>
    <script src="../assets/js/menu.js"></script>
    <script src="../assets/js/usuario.js"></script>
    <script>
        // Datos que necesita el script externo para pre-fill (seguro: solo valores públicos de sesión)
        window.USER_PROFILE_DATA = <?= json_encode([
                                        'nombre_completo' => $_SESSION['nombre_completo'] ?? '',
                                        'nombre_usuario' => $_SESSION['username'] ?? '',
                                        'departamento' => $_SESSION['departamento'] ?? ''
                                    ]) ?>;
    </script>
    <script src="../assets/js/user_profile_modals.js"></script>
</body>

</html>