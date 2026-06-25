<?php
include("../config/connection.php");

//Verificar si la conexión fue exitosa
if (!$con) {
    error_log("Error de conexión: " . mysqli_connect_error());
    $_SESSION['status_message'] = "Error interno de la base de datos.";
    $_SESSION['status_type'] = "error";
    header("Location: ../../views/horarios.php");
    exit();
}

//Obtener el Id del horario desde la URL (GET)
$id_horario_a_eliminar = $_GET['id_horario'] ?? null;

if (!$id_horario_a_eliminar || !filter_var($id_horario_a_eliminar, FILTER_VALIDATE_INT) || (int)$id_horario_a_eliminar <= 0) {
    error_log("ID de horario inválido.");
    $_SESSION['status_message'] = "ID de horario inválido.";
    $_SESSION['status_type'] = "error";
    header("Location: ../../views/horarios.php");
    exit();
}

//Preparar la consulta SQL con SENTENCIAS PREPARADAS
$sql_delete = "DELETE FROM horarios WHERE id_horario = ?";
$stmt_delete = $con->prepare($sql_delete);

if ($stmt_delete === FALSE) {
    error_log("Error en la preparación de la consulta: " . mysqli_error($con));
    $_SESSION['status_message'] = "Error interno de la base de datos.";
    $_SESSION['status_type'] = "error";
    header("Location: ../../views/horarios.php");
    exit();
}

//Vincular el parametro (El id del horario)
// 'i' indica que es un entero
$stmt_delete->bind_param('i', $id_horario_a_eliminar);

if ($stmt_delete->execute()) {
    $_SESSION['status_message'] = "Horario eliminado exitosamente.";
    $_SESSION['status_type'] = "success";
    header("Location: ../../views/horarios.php");
    exit();
} else {
    error_log("Error al eliminar el horario: " . mysqli_error($con));
    $_SESSION['status_message'] = "Error interno de la base de datos.";
    $_SESSION['status_type'] = "error";
    header("Location: ../../views/horarios.php");
    exit();
}

$stmt_delete->close();
$con->close();
