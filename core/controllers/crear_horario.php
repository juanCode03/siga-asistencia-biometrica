<?php
session_start();
include("../config/connection.php");

// Verificar que la solicitud sea POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    // Si no es una solicitud POST, redirigir o mostrar un error
    header("Location: ../../views/horarios.php?status=error&message=Acceso no permitido directamente.");
    exit();
}
// Verificar si la conexión fue exitosa
if (!$con) {
    error_log("Error de conexión: " . mysqli_connect_error());
    $_SESSION['status_message'] = "Error interno de la base de datos.";
    $_SESSION['status_type'] = "error";
    header("Location: ../../views/horarios.php");
    exit();
}

//Obtener y sanear los datos del formulario
$hora_entrada = trim($_POST['horaEntrada'] ?? '');
$hora_salida = trim($_POST['horaSalida'] ?? '');

$errores = [];
//Validaciones básicas
if (empty($hora_entrada)) {
    $errores[] = "La hora de entrada es obligatoria.";
}
if (empty($hora_salida)) {
    $errores[] = "La hora de salida es obligatoria.";
}
if (!empty($id_horario_edit) && (!filter_var($id_horario_edit, FILTER_VALIDATE_INT) || (int)$id_horario_edit <= 0)) {
    $errores[] = "ID de horario para editar no válido.";
}
if (!empty($hora_entrada) && !empty($hora_salida) && $hora_entrada >= $hora_salida) {
    $errores[] = "La hora de entrada debe ser anterior a la hora de salida.";
}
if (!empty($errores)) {
    $_SESSION['status_message'] = implode(" ", $errores);
    $_SESSION['status_type'] = "error";
}
// Insertar o actualizar en la base de datos
if (empty($errores)) {
    $stmt = $con->prepare("INSERT INTO horarios (hora_entrada, hora_salida) VALUES (?, ?)");
    if ($stmt) {
        $stmt->bind_param("ss", $hora_entrada, $hora_salida);
        if ($stmt->execute()) {
            $_SESSION['status_message'] = "Horario creado exitosamente.";
            $_SESSION['status_type'] = "success";
        } else {
            error_log("Error al ejecutar la consulta: " . $stmt->error);
            $_SESSION['status_message'] = "Error al crear el horario.";
            $_SESSION['status_type'] = "error";
        }
        $stmt->close();
    } else {
        error_log("Error al preparar la consulta: " . $con->error);
        $_SESSION['status_message'] = "Error interno de la base de datos.";
        $_SESSION['status_type'] = "error";
    }
}
header("Location: ../../views/horarios.php");
exit();
