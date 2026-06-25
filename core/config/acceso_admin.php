<?php
session_start(); // Siempre al inicio de cualquier archivo que use sesiones

// Si el usuario no está logueado, redirigir al login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    // header("Location: ../html/login.php?status=error&message=" . urlencode("Por favor, inicie sesión para acceder."));
    $_SESSION['status_message'] = "Por favor, inicie sesión para acceder.";
    $_SESSION['status_type'] = "error"; // Tipo de mensaje (success, error, info)
    header("Location: ../views/login.php");
    exit();
}

// OPCIONAL: Control de acceso basado en roles
// Si, por ejemplo, solo los administradores (id_rol = 1) pueden ver ciertas páginas

if ($_SESSION['user_rol'] != 1) {
    // header("Location: ../html/index.php?status=error&message=" . urlencode("No tienes permisos para acceder a esta sección."));
    $_SESSION['status_message'] = "No tienes permisos para acceder a esta sección.";
    $_SESSION['status_type'] = "error"; // Tipo de mensaje (success, error, info)
    header("Location: ../views/index.php");
    exit();
}

// Incluye tu conexión y otras configuraciones solo DESPUÉS de la verificación de sesión
include("connection.php"); // O tu archivo init.php


if (!$con) {
    // Si la conexión falla, incluso después del login, es un error grave.
    error_log("Error de conexión a la BD en página protegida: " . mysqli_connect_error());
    // header("Location: ../html/error.php?message=" . urlencode("Problema con la base de datos. Contacte al soporte."));
    $_SESSION['status_message'] = "Problema con la base de datos. Contacte al soporte.";
    $_SESSION['status_type'] = "error"; // Tipo de mensaje (success, error, info)
    header("Location: ../views/error.php");
    exit();
}