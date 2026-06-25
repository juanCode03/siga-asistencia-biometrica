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
$current = $_POST['current_password'] ?? '';
$new = $_POST['new_password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if (empty($current) || empty($new) || empty($confirm)) {
    $_SESSION['status_message'] = 'Todos los campos son obligatorios.';
    $_SESSION['status_type'] = 'error';
    header('Location: ../../views/user_profile.php');
    exit();
}

if ($new !== $confirm) {
    $_SESSION['status_message'] = 'La nueva contraseña y la confirmación no coinciden.';
    $_SESSION['status_type'] = 'error';
    header('Location: ../../views/user_profile.php');
    exit();
}

// Obtener hash actual
$stmt = $con->prepare('SELECT contrasena_cifrada FROM usuarios WHERE id_usuario = ? LIMIT 1');
if ($stmt === false) {
    error_log('change_password prepare error: ' . $con->error);
    $_SESSION['status_message'] = 'Error interno.';
    $_SESSION['status_type'] = 'error';
    header('Location: ../../views/user_profile.php');
    exit();
}
$stmt->bind_param('i', $user_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows !== 1) {
    $_SESSION['status_message'] = 'Usuario no encontrado.';
    $_SESSION['status_type'] = 'error';
    $stmt->close();
    header('Location: ../../views/user_profile.php');
    exit();
}
$row = $res->fetch_assoc();
$hash = $row['contrasena_cifrada'];

if (!password_verify($current, $hash)) {
    $_SESSION['status_message'] = 'La contraseña actual es incorrecta.';
    $_SESSION['status_type'] = 'error';
    $stmt->close();
    header('Location: ../../views/user_profile.php');
    exit();
}

// Update password
$new_hash = password_hash($new, PASSWORD_DEFAULT);
$upd = $con->prepare('UPDATE usuarios SET contrasena_cifrada = ? WHERE id_usuario = ?');
if ($upd === false) {
    error_log('change_password update prepare: ' . $con->error);
    $_SESSION['status_message'] = 'Error interno al preparar la actualización.';
    $_SESSION['status_type'] = 'error';
    header('Location: ../../views/user_profile.php');
    exit();
}
$upd->bind_param('si', $new_hash, $user_id);
if ($upd->execute()) {
    $_SESSION['status_message'] = 'Contraseña actualizada correctamente.';
    $_SESSION['status_type'] = 'success';
    $upd->close();
    header('Location: ../../views/user_profile.php');
    exit();
} else {
    error_log('change_password execute error: ' . $upd->error);
    $_SESSION['status_message'] = 'Error al actualizar la contraseña.';
    $_SESSION['status_type'] = 'error';
    $upd->close();
    header('Location: ../../views/user_profile.php');
    exit();
}
