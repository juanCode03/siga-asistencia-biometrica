<?php
session_start();
include("../config/connection.php");

// Verifica si la conexión fue exitosa
if (!$con) {
    error_log("Error de conexión en login_process.php: " . mysqli_connect_error());
    $_SESSION['status_message'] = "Error interno de la base de datos. Por favor, inténtelo más tarde.";
    $_SESSION['status_type'] = "error"; // Tipo de mensaje (success, error, info)
    header("Location: ../../views/login.php");
    exit();
}

// Obtener y sanear los datos del formulario de login
$usuario_ingresado = trim($_POST['usuario'] ?? '');
$pass_ingresada_plana = trim($_POST['password'] ?? '');

// Validaciones básicas
if (empty($usuario_ingresado) || empty($pass_ingresada_plana)) {
    $_SESSION['status_message'] = "Por favor, ingrese usuario y contraseña.";
    $_SESSION['status_type'] = "error"; // Tipo de mensaje (success, error, info)
    header("Location: ../../views/login.php");
    exit();
}

// Consultar la base de datos para obtener el hash de la contraseña y los datos del usuario
$sql_get_user = "SELECT id_usuario, nombre_usuario, contrasena_cifrada, id_rol, id_departamento FROM usuarios WHERE nombre_usuario = ?";
$stmt_get_user = $con->prepare($sql_get_user);

if ($stmt_get_user === FALSE) {
    error_log("Error al preparar SELECT de login: " . $con->error);
    // header("Location: ../html/login.php?status=error&message=" . urlencode("Error interno del servidor al verificar usuario."));
    $_SESSION['status_message'] = "Error interno del servidor al verificar usuario.";
    $_SESSION['status_type'] = "error"; // Tipo de mensaje (success, error, info)
    header("Location: ../../views/login.php");
    exit();
}

$stmt_get_user->bind_param("s", $usuario_ingresado);
$stmt_get_user->execute();
$result_user = $stmt_get_user->get_result();

if ($result_user->num_rows === 1) {
    $user_data = $result_user->fetch_assoc();
    $hash_almacenado = $user_data['contrasena_cifrada'];

    // 4. Verificar la contraseña ingresada con el hash almacenado
    $verify = password_verify($pass_ingresada_plana, $hash_almacenado);

    if ($verify) {
        // Contraseña correcta: Crear variables de sesión y redirigir
        $_SESSION['loggedin'] = TRUE; // Indica que el usuario está logueado
        $_SESSION['user_id'] = $user_data['id_usuario'];
        $_SESSION['username'] = $user_data['nombre_usuario'];
        $_SESSION['user_rol'] = $user_data['id_rol']; // Guarda el rol para control de acceso
        $_SESSION['user_departamento_id'] = $user_data['id_departamento']; // Guarda el departamento del usuario

        // Redirigir al panel de control o a la página principal de la aplicación
        // header("Location: ../html/index.php?status=message=" . urlencode("Has iniciado sesión exitosamente."));
        $_SESSION['status_message'] = "Has iniciado sesión exitosamente.";
        $_SESSION['status_type'] = "success"; // Tipo de mensaje (success, error, info)
        header("Location: ../../views/index.php");
        exit();
    } else {
        // Contraseña incorrecta
        // header("Location: ../html/login.php?status=error&message=" . urlencode("Contraseña incorrecta."));
        $_SESSION['status_message'] = "Contraseña incorrecta.";
        $_SESSION['status_type'] = "error"; // Tipo de mensaje (success, error, info)
        header("Location: ../../views/login.php");
        exit();
    }
} else {
    // Usuario no encontrado
    $_SESSION['status_message'] = "No se pudo encontrar el Usuario.";
    $_SESSION['status_type'] = "error"; // Tipo de mensaje (success, error, info)
    header("Location: ../../views/login.php");
    exit();
}

$stmt_get_user->close();
$con->close();
