<?php
session_start();
include("../config/connection.php");

// Verificar si la conexion fue exitosa
if (!$con) {
    error_log("Error de conexión en delete_empleado.php: " . mysqli_connect_error());
    header("Location: ../../views/empleados.php?status=error&message=" . urlencode("Error de conexión a la base de datos"));
    exit();
}

//Obtener el ID del empleado desde la URL (GET)
$id_empleado_a_eliminar = $_GET['id_empleado'] ?? null;

// Validar el ID del empleado
if (!$id_empleado_a_eliminar || !filter_var($id_empleado_a_eliminar, FILTER_VALIDATE_INT) || (int)$id_empleado_a_eliminar <= 0) {
    // header("Location: ../../html/empleados.php?status+error&message=" . urlencode("ID empleado no especificado o inválido para eliminar"));
    $_SESSION['status_message'] = "ID empleado no especificado o inválido para eliminar.";
    $_SESSION['status_type'] = "error";
    header("Location: ../../views/empleados.php");
    exit();
}

// Preparar la consulta SQL con SENTENCIAS PREPARADAS (¡CRÍTICO PARA LA SEGURIDAD!)
$sql_delete = "DELETE FROM empleados WHERE id_empleado = ?";
$stmt_delete = $con->prepare($sql_delete);

if ($stmt_delete === FALSE) {
    error_log("Error al presentar la consulta DELETE en delete_empleado.php" . $con->error);
    header("Location: ../../views/empleados.php?status=error&message=" . urlencode("Error interno al preparar la operación de eliminación"));
    exit();
}

// Vincular el parámetro (El id del empleado)
// 'i' indica que es un entero
$stmt_delete->bind_param("i", $id_empleado_a_eliminar);
// Antes de eliminar al empleado, eliminar registros asociados en 'asistencias'
// para permitir la eliminación aun cuando existan dependencias del simulador.
// Hacemos todo en una transacción para mantener consistencia.
if (!$con->begin_transaction()) {
    error_log('No se pudo iniciar transacción en delete_empleado.php: ' . $con->error);
}

$del_asist_sql = "DELETE FROM asistencias WHERE id_empleado = ?";
$stmt_del_asist = $con->prepare($del_asist_sql);
if ($stmt_del_asist) {
    $stmt_del_asist->bind_param('i', $id_empleado_a_eliminar);
    if (!$stmt_del_asist->execute()) {
        error_log('Error al eliminar asistencias relacionadas: ' . $stmt_del_asist->error);
        $con->rollback();
        $_SESSION['status_message'] = "Error al eliminar datos asociados al empleado.";
        $_SESSION['status_type'] = "error";
        header("Location: ../../views/empleados.php");
        exit();
    }
    $stmt_del_asist->close();
} else {
    // Si no pudimos preparar la sentencia, hacer rollback y salir
    error_log('Error preparando DELETE asistencias: ' . $con->error);
    $con->rollback();
    $_SESSION['status_message'] = "Error interno al intentar limpiar datos asociados.";
    $_SESSION['status_type'] = "error";
    header("Location: ../../views/empleados.php");
    exit();
}

// Ejecutar la consulta de eliminación del empleado
if ($stmt_delete->execute()) {
    // commit de la transacción
    $con->commit();
    //Éxito: Redirigir de vuelta a la página de empleados con un mensaje de éxito
    // header("Location: ../../html/empleados.php?status=success&message=" . urlencode("Empleado eliminado exitosamente."));
    $_SESSION['status_message'] = "Empleado eliminado exitosamente.";
    $_SESSION['status_type'] = "success";
    header("Location: ../../views/empleados.php");
    exit();
} else {
    //Error en la ejecución
    error_log("Error al eliminar empleado de la BD: " . $stmt_delete->error);

    // Opcional: Puedes añadir lógica para errores específicos, por ejemplo, si hay restricciones de clave foránea
    if ($stmt_delete->errno == 1451) { // Código de error para "Cannot delete or update a parent row: a foreign key constraint fails"
        // header("Location: ../../html/empleados.php?status=error&message=" . urlencode("No se puede eliminar el empleado porque está asociado a registros de asistencia u otros datos."));
        $_SESSION['status_message'] = "No se puede eliminar el empleado porque está asociado a registros de asistencia u otros datos.";
        $_SESSION['status_type'] = "error";
    } else {
        $_SESSION['status_message'] = "Error desconocido al intentar eliminar el empleado.";
        $_SESSION['status_type'] = "error";
    }
    $con->rollback();
    header("Location: ../../views/empleados.php");
    exit();
}

$stmt_delete->close();
$con->close();
