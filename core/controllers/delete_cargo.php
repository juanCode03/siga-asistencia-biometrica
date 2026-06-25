<?php
include("../config/connection.php");

//Verificar si la conexión fue exitosa
if (!$con) {
    error_log("Error de conexión en delete_cargo.php: " . mysqli_connect_error());
    header("Location: ../html/cargo.php?status=error&message=" . urlencode("Error de conexión a la base de datos."));
    exit();
}

//Obtener el ID del empleado desde la URL (GET)
$id_cargo_a_eliminar = $_GET['id_cargo'] ?? null;

if (!$id_cargo_a_eliminar || !filter_var($id_cargo_a_eliminar, FILTER_VALIDATE_INT) || (int)$id_cargo_a_eliminar <= 0) {
    $_SESSION['status_message'] = "ID de cargo inválido.";
    $_SESSION['status_type'] = "error";
    header("Location: ../views/cargo.php");
    exit();
}

//Preparar la consulta SQL con SENTENCIAS PREPARADAS
$sql_delete = "DELETE FROM cargos WHERE id_cargo = ?";
$stmt_delete = $con->prepare($sql_delete);

if ($stmt_delete === FALSE) {
    error_log("Error al preparar la consulta DELETE en delete_cargo.php" . $con->error);
    header("Location: ../../views/cargo.php?status=error&message=" . urlencode("Error al preparar la consulta."));
    exit();
}

//Vincular el parametro (El id del empleado)
// 'i' indica que es un entero
$stmt_delete->bind_param("i", $id_cargo_a_eliminar);

if ($stmt_delete->execute()) {
    //Éxito: Redirigir de vuelta a la página de empleados con un mensaje de éxito
    // header("Location: ../../html/cargo.php?status=success&message=" . urlencode("Cargo eliminado exitosamente."));
    $_SESSION['status_message'] = "Cargo eliminado exitosamente.";
    $_SESSION['status_type'] = "success";
    header("Location: ../../views/cargo.php");
    exit();
} else {
    //Error en la ejecución
    error_log("Error al eliminar cargo de la BD: " . $stmt_delete->error);

    if ($stmt_delete->errno == 1451) { // Código de error para "Cannot delete or update a parent row: a foreign key constraint fails"
        $_SESSION['status_message'] = "No puede eliminar el cargo porque está asociado a registros de asistencia u otros datos."; 
        $_SESSION['status_type'] = "error";
        header("Location: ../../views/cargo.php");
    } else {
        $_SESSION['status_message'] = "Error desconocido al intentar eliminar el cargo";
        $_SESSION['status_type'] = "error";
        header("Location: ../../views/cargo.php");
    }
    exit();
}
$stmt_delete->close();
$con->close();