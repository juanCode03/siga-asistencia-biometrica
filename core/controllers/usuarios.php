<?php
session_start();
include("../config/connection.php");

// Verificar que la solicitud sea POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    // Si no es una solicitud POST, redirigir o mostrar un error
    header("Location: ../../views/usuarios.php?status=error&message=Acceso no permitido directamente.");
    exit();
}

// Verificar si la conexión fue exitosa
if (!$con) {
    error_log("Error de conexión en procesar_registro_producto.php: " . mysqli_connect_error());
    header("Location: ../../views/usuarios.php?status=error&message=Error interno de base de datos.");
    exit();
}

//Obtener los datos del formulario
$nombre_completo = trim($_POST['nombreCompleto'] ?? '');
$nombre_usuario = trim($_POST['user'] ?? '');
$id_rol = $_POST['user_rol'] ?? '';
$id_departamento = $_POST['user_departamento'] ?? '';
$pass = $_POST['password'] ?? '';

// Campo oculto que indica si es una edición
$id_usuarios_edit = filter_var($_POST['id_usuario_edit'] ?? '', FILTER_VALIDATE_INT);

$errores = [];

//Validaciones básicas
if (empty($nombre_completo)) $errores[] = "El nombre completo es obligatorio.";
if (empty($nombre_usuario)) $errores[] = "El nombre de usuario es obligatorio.";
if (!$id_rol || $id_rol <= 0) $errores[] = "Debe seleccionar un rol válido";
if ($id_departamento && $id_departamento <= 0) $errores[] = "Debe seleccionar un departamento válido";

// Si hay errores en las validaciones iniciales
if (!empty($errores)) {
    // header("Location: ../../views/usuarios.php?status=error&message=" . urlencode(implode(" ", $errores)));
    $_SESSION['status_message'] = implode(" ", $errores);
    $_SESSION['status_type'] = "error";
    header("Location: ../../views/usuarios.php");
    exit();
}

if ($id_usuarios_edit) {
    // --- LÓGICA DE EDICIÓN ---
    // Asegurarse de que el usuario a editar exista y no se intente cambiar el nombre_usuario a uno ya existente
    $check_user_stmt = $con->prepare("SELECT id_usuario FROM usuarios WHERE nombre_usuario = ? AND id_usuario != ?");
    if ($check_user_stmt === FALSE) {
        error_log("Error al preparar la consulta de verificación en edición: " . $con->error);
        // header("Location: ../../views/usuarios.php?status=error&message=" . urlencode("Error interno al verificar usuario"));
        $_SESSION['status_message'] = "Error interno al verificar usuario.";
        $_SESSION['status_type'] = "error";
        header("Location: ../../views/usuarios.php");
        exit();
    }
    $check_user_stmt->bind_param("si", $nombre_usuario, $id_usuarios_edit);
    $check_user_stmt->execute();
    $check_user_stmt->store_result();

    if ($check_user_stmt->num_rows > 0) {
        $check_user_stmt->close();
        $con->close();
        // header("Location: ../../views/usuarios.php?status=error&message=" . urlencode("El nombre de usuario '{$nombre_usuario}' ya está en uso por otro usuario"));
        $_SESSION['status_message'] = "El nombre de usuario '{$nombre_usuario}' ya está en uso por otro usuario.";
        $_SESSION['status_type'] = "error";
        header("Location: ../../views/usuarios.php");
        exit();
    }
    $check_user_stmt->close();

    $sql_update = "UPDATE usuarios SET nombre_completo = ?, nombre_usuario = ?, id_rol = ?, id_departamento = ?";
    $types = "ssii";
    $params = [$nombre_completo, $nombre_usuario, $id_rol, $id_departamento];

    if (!empty($pass)) { // Si se proporciona una nueva contraseña
        $pass_cifrada = password_hash($pass, PASSWORD_DEFAULT);
        $sql_update .= ", contrasena_cifrada = ?";
        $types .= "s";
        $params[] = $pass_cifrada;
    }

    $sql_update .= " WHERE id_usuario = ?";
    $types .= "i";
    $params[] = $id_usuarios_edit;

    $stmt_update = $con->prepare($sql_update);

    if ($stmt_update === FALSE) {
        error_log("Error al preparar la consulta UPDATE: " . $con->error);
        // header("Location: ../../views/usuarios.php?status=error&message=" . urlencode("Error interno al preparar la operación de edición."));
        $_SESSION['status_message'] = "Error interno al preparar la operación de edición.";
        $_SESSION['status_type'] = "error";
        header("Location: ../../views/usuarios.php");
        exit();
    }

    //Usar call_user_func_array para bind_param con array de parámetros dinámico
    call_user_func_array([$stmt_update, 'bind_param'], array_merge([$types], $params));

    if ($stmt_update->execute()) {
        // header("Location: ../../views/usuarios.php?status=success&message=" . urlencode("Usuario actualizado exitosamente"));
        $_SESSION['status_message'] = "Usuario actualizado exitosamente.";
        $_SESSION['status_type'] = "success";
        header("Location: ../../views/usuarios.php");
        exit();
    } else {
        error_log("Error al actualizar usuario en DB: " . $stmt_update->error);
        if ($stmt_update->errno == 1452) { // Clave foránea (departamento no válido)
            $_SESSION['status_message'] = "El departamento seleccionado no es válido.";
            $_SESSION['status_type'] = "error";
            header("Location: ../../views/usuarios.php");
        } else {
            // header("Location: ../../views/usuarios.php?status=error&message=" . urlencode("Error desconocido al actualizar el usuario."));
            $_SESSION['status_message'] = "Error desconocido al actualizar el usuario.";
            $_SESSION['status_type'] = "error";
            header("Location: ../../views/usuarios.php");
        }
        exit();
    }
    $stmt_update->close();
} else {
    // --- LÓGICA DE CREACIÓN DE NUEVO USUARIO ---

    if (empty($pass)) { // La contraseña es obligatoria para un nuevo usuario
        // header("Location: ../html/usuarios.php?status=error&message=" . urlencode("La contraseña es obligatoria para un nuevo usuario."));
        $_SESSION['status_message'] = "La contraseña es obligatoria para un nuevo usuario.";
        $_SESSION['status_type'] = "error";
        header("Location: ../../views/usuarios.php");
        exit();
    }

    //Verificar si el nombre de usuario ya existe al crear uno nuevo
    $check_user_stmt = $con->prepare("SELECT id_usuario FROM usuarios WHERE nombre_usuario = ?");
    if ($check_user_stmt === FALSE) {
        error_log("Error al preparar la consulta de verificación de existencia: " . $con->error);
        $_SESSION['status_message'] = "Error interno al verificar usuario existente.";
        $_SESSION['status_type'] = "error";
        header("Location: ../../views/usuarios.php");
        exit();
    }
    $check_user_stmt->bind_param("s", $nombre_usuario);
    $check_user_stmt->execute();
    $check_user_stmt->store_result();

    if ($check_user_stmt->num_rows > 0) {
        $check_user_stmt->close();
        $con->close();
        $_SESSION['status_message'] = "El nombre de usuario '{$nombre_usuario}' ya está registrado. Por favor, elige otro.";
        $_SESSION['status_type'] = "error";
        header("Location: ../../views/usuarios.php");
        exit();
    }
    $check_user_stmt->close();

    // Cifrar la contraseña
    $pass_cifrada = password_hash($pass, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nombre_completo, nombre_usuario, contrasena_cifrada, id_rol, id_departamento)
        VALUES (?, ?, ?, ?, ?)";

    $stmt = $con->prepare($sql);

    if ($stmt === FALSE) {
        error_log("Error al preparar la consulta INSERT: " . $con->error);
        // header("Location: ../../views/usuarios.php?status=error&message=" . urlencode("Error interno al preparar la operación de creación.")); // Redirige a la página de empleados
        $_SESSION['status_message'] = "Error interno al preparar la operación de creación.";
        $_SESSION['status_type'] = "error";
        header("Location: ../../views/usuarios.php");
        exit();
    }

    $stmt->bind_param("sssii", $nombre_completo, $nombre_usuario, $pass_cifrada, $id_rol, $id_departamento);

    if ($stmt->execute()) {
        // header("location: ../html/usuarios.php?status=success&message=" . urlencode("Usuario registrado exitosamente."));
        $_SESSION['status_message'] = "Usuario registrado exitosamente.";
        $_SESSION['status_type'] = "success";
        header("Location: ../../views/usuarios.php");
        exit();
    } else {
        // Error en la ejecución
        error_log("Error al insertar usuario en DB: " . $stmt->error);
        // Detectar específicamente el error de clave foránea (MySQL error code 1452)
        if ($stmt->errno == 1452) {
            // Mensaje más específico para el usuario
            // header("Location: ../html/usuarios.php?status=error&message=" . urlencode("Error: Una de las selecciones de Rol no es válida."));
            $_SESSION['status_message'] = "Error: Una de las selecciones de Rol no es válida.";
            $_SESSION['status_type'] = "error";
            header("Location: ../../views/usuarios.php");
        } elseif ($stmt->errno == 1062) {
            // header("Location: ../html/usuarios.php?status=error&message=" . urlencode("Error: El usuario ya existe. Por favor, elige otro."));
            $_SESSION['status_message'] = "Error: El usuario ya existe. Por favor, elige otro.";
            $_SESSION['status_type'] = "error";
            header("Location: ../../views/usuarios.php");
        } else {
            // Mensaje de error general de inserción
            // header("Location: ../html/usuarios.php?status=error&message=" . urlencode("Error desconocido al registrar el Usuario."));
            $_SESSION['status_message'] = "Error desconocido al registrar el Usuario.";
            $_SESSION['status_type'] = "error";
            header("Location: ../../views/usuarios.php");
        }
        exit();
    }
    $stmt->close();
}

$con->close();
