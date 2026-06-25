<?php include("../core/config/privilegios.php");

$basePath = '';
$scriptName = $_SERVER['PHP_SELF'] ?? '';
if (strpos($scriptName, '/simulador/') !== false) {
    $basePath = '../views/';
}
?>

<aside class="sidebar" id="sidebar">
    
    <ul>
        <div class="sidebar-title">
            <i class="fa fa-user-circle"></i>
            <span class="user-name">
                <?php
                if (isset($_SESSION['username'])) {
                    echo '<a href="' . $basePath . 'user_profile.php" style="color: #fff; text-decoration: none;">';
                    echo htmlspecialchars($_SESSION['username']);
                    echo '</a>';
                } else {
                    echo "Usuario";
                }
                ?>
            </span>
        </div>
        <li>
            <a href="<?php echo $basePath; ?>index.php"><i class="fa fa-tachometer-alt"></i> Panel de control</a>
        </li>
        <?php if ($es_administrador): ?>
            <li>
                <a href="<?php echo $basePath; ?>horarios.php"><i class="fa fa-clock"></i> Horarios</a>
            </li>
            <li>
                <a href="<?php echo $basePath; ?>usuarios.php"><i class="fa fa-user"></i> Usuarios</a>
            </li>
        <?php endif; ?>
        <li class="has-submenu open">
            <a href="#" onclick="toggleSubmenu(event)">
                <i class="fa fa-calendar-check"></i> Asistencias
                <i class="fa fa-caret-down"></i>
            </a>
            <ul class="submenu">
                <li>
                    <a href="<?php echo $basePath; ?>asistenciaempleado.php"><i class="fa fa-user-check"></i> Por empleado</a>
                </li>
                <li>
                    <?php if ($es_administrador): ?>
                        <a href="<?php echo $basePath; ?>asistenciadepartamento.php"><i class="fa fa-building"></i> Por departamento</a>
                    <?php endif; ?>
                </li>
            </ul>
        </li>
        <li>
            <a href="<?php echo $basePath; ?>empleados.php"><i class="fa fa-users"></i> Empleados</a>
        </li>
        <li>
            <?php
            // Mostrar enlace al simulador para administradores, RRHH o jefes de departamento
            $mostrar_simulador = false;
            if (isset($es_administrador) && $es_administrador) $mostrar_simulador = true;
            if (!$mostrar_simulador && isset($_SESSION['rol'])) {
                $r = strtolower(trim($_SESSION['rol']));
                if (in_array($r, ['rrhh', 'administrador', 'jefe de departamento'])) $mostrar_simulador = true;
            }
            if ($mostrar_simulador):
            ?>
                <a href="../simulador/simulador_view.php"><i class="fa fa-fingerprint"></i> Simulador</a>
            <?php endif; ?>
        </li>
        <?php if ($es_administrador): ?>
            <li>
                <a href="<?php echo $basePath; ?>cargo.php"><i class="fa fa-briefcase"></i> Cargo</a>
            </li>
        <?php endif; ?>
    </ul>
    <div>
            <a href="../core/controllers/logout.php" class="btn-logout"><i class="fa fa-sign-out-alt"></i> Cerrar Sesión</a>
    </div>
</aside>

<script src="../assets/js/menu_activo.js"></script>