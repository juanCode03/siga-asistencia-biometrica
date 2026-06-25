<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheetwebsite icon" type="png" href="../assets/images/logo.jpg">
    <link rel="stylesheet" href="../assets/css/stylepanel.css" />
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div id="status-message-container"></div> <!-- Contenedor para mensajes de estado -->
    <div class="logo-container">
        <img src="../assets/images/logo.jpg" alt="Logo" class="logo-img">
        CORPOGUAICA
    </div>
    <form action="../core/controllers/login_handler.php" method="post">
        <img src="../assets/images/logo.jpg" alt="user-img">
        <label for="username" Usuario></label>
        <input type="text" name="usuario" id="username" placeholder="Usuario">
        <label for="password" Contraseña></label>
        <input type="password" name="password" id="password" placeholder="Contraseña">
        <div class="box-visible">
            <input type="checkbox" id="visible">
            <label for="visible"> Mostrar contraseña</label>
        </div>
        <button type="submit" id="submit">Iniciar sesión</button>
    </form>
    <script src="../assets/js/login.js" defer></script>
    <footer class="footer-copy">
        <p>Copyright &copy <span id="current-year"></span>Corpoguaica</p>
    </footer>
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