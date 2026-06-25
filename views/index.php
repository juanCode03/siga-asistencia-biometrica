<?php
include("../core/config/acceso_alls.php"); // Asegúrate de que este archivo inicia la sesión y verifica el acceso
include("../core/models/total_empleados.php");
include("../core/models/total_atiempo_mes.php");
include("../core/models/total_atiempo_hoy.php");
include("../core/models/total_tarde_hoy.php");
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Panel de Control</title>
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheetwebsite icon" type="png" href="../assets/images/logo.jpg" />
  <link rel="stylesheet" href="../assets/css/stylepanel.css" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
  <div id="status-message-container"></div>
  <!-- Botón para abrir/cerrar el menú -->
  <button class="sidebar-toggle" id="sidebarToggle">
    <i class="fa fa-bars"></i>
  </button>

  <!-- Menú lateral -->
  <?php include("sidebar.php"); ?>

  <!-- Contenido principal -->
  <main class="dashboard">
    <!-- Banners -->
    <section class="banners">
      <div class="banner total-empleados">
        <i class="fa-solid fa-users"></i>
        <h3>Total de empleados</h3>
        <span id="total-empleados">
          <?php echo $total_empleados; ?>
        </span>
      </div>
      <div class="banner a-tiempo-mes">
        <i class="fa-solid fa-chart-pie"></i>
        <h3>Empleados a tiempo (mes)</h3>
        <span id="atiempo-mes">
          <?php echo $total_atiempo_mes; ?>
        </span>
      </div>
      <div class="banner a-tiempo-hoy">
        <i class="fa-solid fa-clock"></i>
        <h3>A tiempo (hoy)</h3>
        <span id="atiempo-hoy">
          <?php echo $total_atiempo_hoy; ?>
        </span>
      </div>
      <div class="banner tarde-hoy">
        <i class="fa-solid fa-triangle-exclamation"></i>
        <h3>Tarde (hoy)</h3>
        <span id="tarde-hoy">
          <?php echo $total_tarde_hoy; ?>
        </span>
      </div>
    </section>

    <!-- Gráfica -->
    <section class="grafica">
      <h2>Informe de asistencia mensual</h2>
      <canvas id="grafica-mensual"></canvas>
    </section>
  </main>

  <!-- Modal de empleados -->
  <div id="modal-empleados" class="modal">
    <div class="modal-content">
      <span class="close-button">&times;</span>
      <h2>Detalle de Empleados</h2>
      <div id="lista-empleados-container">
        <p>Cargando...</p>
      </div>
    </div>
  </div>

  <script src="../assets/js/menu.js"></script>
  <script src="../assets/js/deshboard.js"></script>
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