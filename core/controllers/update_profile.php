<?php
session_start();
include("../config/connection.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../views/user_profile.php');
    exit();
}

if (empty($_SESSION['user_id'])) {
    $_SESSION['status_message'] = 'Acceso no autorizado.';
    $_SESSION['status_type'] = 'error';
    header('Location: ../../views/login.php');
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$nombreCompleto = trim($_POST['nombreCompleto'] ?? '');
$nombreUsuario = trim($_POST['user'] ?? '');

if (empty($nombreCompleto) || empty($nombreUsuario)) {
    $_SESSION['status_message'] = 'Nombre completo y usuario son obligatorios.';
    $_SESSION['status_type'] = 'error';
    header('Location: ../../views/user_profile.php');
    exit();
}

// Verificar que el nombre de usuario no esté en uso por otro usuario
$check = $con->prepare("SELECT id_usuario FROM usuarios WHERE nombre_usuario = ? AND id_usuario != ?");
if ($check === false) {
    error_log('update_profile: prepare error: ' . $con->error);
    $_SESSION['status_message'] = 'Error interno.';
    $_SESSION['status_type'] = 'error';
    header('Location: ../../views/user_profile.php');
    exit();
}
$check->bind_param('si', $nombreUsuario, $user_id);
$check->execute();
$check->store_result();
if ($check->num_rows > 0) {
    $_SESSION['status_message'] = "El nombre de usuario '{$nombreUsuario}' ya está en uso.";
    $_SESSION['status_type'] = 'error';
    $check->close();
    header('Location: ../../views/user_profile.php');
    exit();
}
$check->close();

// Actualizar nombre completo y nombre de usuario
$stmt = $con->prepare("UPDATE usuarios SET nombre_completo = ?, nombre_usuario = ? WHERE id_usuario = ?");
if ($stmt === false) {
    error_log('update_profile: prepare error: ' . $con->error);
    $_SESSION['status_message'] = 'Error interno al preparar la actualización.';
    $_SESSION['status_type'] = 'error';
    header('Location: ../../views/user_profile.php');
    exit();
}
$stmt->bind_param('ssi', $nombreCompleto, $nombreUsuario, $user_id);
if ($stmt->execute()) {
    // Actualizar datos de sesión si cambió el usuario/nombre
    $_SESSION['username'] = $nombreUsuario;
    $_SESSION['nombre_completo'] = $nombreCompleto;
    $_SESSION['status_message'] = 'Perfil actualizado correctamente.';
    $_SESSION['status_type'] = 'success';
    header('Location: ../../views/user_profile.php');
    exit();
} else {
    error_log('update_profile execute error: ' . $stmt->error);
    $_SESSION['status_message'] = 'Error al actualizar el perfil.';
    $_SESSION['status_type'] = 'error';
    header('Location: ../../views/user_profile.php');
    exit();
}

$stmt->close();
$con->close();
