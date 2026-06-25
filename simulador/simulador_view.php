<?php
session_start();
// Vista del simulador
if (!isset($empleados)) {
    $empleados = [];
    $empleados_error = '';
    //obtener empleados via controlador MVC
    $ctrl = __DIR__ . '/controllers/simulador_controller.php';
    if (file_exists($ctrl)) {
        require_once $ctrl;
        try {
            $empleados = controller_get_empleados();
        } catch (Exception $e) {
            $empleados_error = 'Error cargando empleados: ' . $e->getMessage();
        }
    } else {
        $empleados_error = 'Controlador no encontrado.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Simulador Biométrico</title>
<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheetwebsite icon" type="png" href="../assets/images/logo.jpg">
    <link rel="stylesheet" href="../assets/css/stylepanel.css">
    <link rel="stylesheet" href="../assets/css/usuarios.css">
<link rel="stylesheet" href="css/simulador.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<!-- Botón para abrir/cerrar el menú -->
  <button class="sidebar-toggle" id="sidebarToggle">
    <i class="fa fa-bars"></i>
  </button>

    <?php include("../views/sidebar.php"); ?>


<div class="container">
    <h1>Simulador de Biometría CORPOGUAICA</h1>

    <?php if (!empty($mensaje)): ?>
        <div class="mensaje"><?php echo htmlspecialchars($mensaje); ?></div>
    <?php endif; ?>

    <form id="formSimulador" method="POST">
        <label>👤 Seleccione empleado:</label>
        <select name="empleado" required>
            <option value="">-- Seleccione --</option>
            <?php if (!empty($empleados) && is_array($empleados)): ?>
                <?php foreach ($empleados as $row): ?>
                    <option value="<?php echo htmlspecialchars($row['id']); ?>"><?php echo htmlspecialchars($row['nombre_completo']); ?></option>
                <?php endforeach; ?>
            <?php else: ?>
                <option value=""><?php echo $empleados_error ? htmlspecialchars($empleados_error) : '(no se pudieron cargar empleados)'; ?></option>
            <?php endif; ?>
        </select>

        <button name="accion" value="ENTRADA" class="btn entrada">Registrar ENTRADA</button>
        <button name="accion" value="SALIDA" class="btn salida">Registrar SALIDA</button>
    </form>

    <h2>🕒 Registros recientes</h2>
    <div id="tablaRegistros">Cargando...</div>

    <h2>📊 Estadísticas</h2>
    <canvas id="grafico" height="120"></canvas>
</div>

<script>
// pasar datos de PHP a JS
window.simuladorServer = {
    empleados: <?php echo json_encode($empleados, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>
};
</script>
<script src="../assets/js/menu.js"></script>
<script src="js/simulador.js"></script>
</body>
</html>
