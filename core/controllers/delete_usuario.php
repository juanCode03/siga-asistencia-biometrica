<?php
include("../config/connection.php");

// Verificar que la conexión fue exitosa
if (!$con) {
    error_log("Error de conexión en delete_usuario.ph: " . mysqli_connect_error());
    header("Location: ../../views/usuarios.php?status=error&message=" . urlencode("Error de conexión a la base de datos"));
    exit();
}

//Obtener id a eliminar
$id_usuario_a_eliminar = $_GET['id_usuario'] ?? null;

//Validar el ID 
if (!$id_usuario_a_eliminar || !filter_var($id_usuario_a_eliminar, FILTER_VALIDATE_INT) || (int)$id_usuario_a_eliminar <= 0) {
    // header("Location: ../../views/usuarios.php?status+error&message=" . urlencode("ID de usuario no especificado o invalido para eliminar"));
    $_SESSION['status_message'] = "ID de usuario no especificado o invalido para eliminar.";
    $_SESSION['status_type'] = "error";
    header("Location: ../../views/usuarios.php");
    exit();
}

// Preparar la consulta SQL con sentencias preparadas
$sql_delete = "DELETE FROM usuarios WHERE id_usuario = ?";
$stmt_delete = $con->prepare($sql_delete);

if ($stmt_delete === FALSE) {
    error_log("Error al preparar la consulta DELETE en delete_usuario.php" . $con->error);
    // header("Location: ../../views/usuarios.php?status=error&message=" . urlencode("Error interno al preparar la operación de eliminación"));
    $_SESSION['status_message'] = "Error interno al preparar la operación de eliminación.";
    $_SESSION['status_type'] = "error";
    header("Location: ../../views/usuarios.php");
    exit();
}

//Vincular el parámetro (id)

$stmt_delete->bind_param("i", $id_usuario_a_eliminar);

// Ejecutar la consulta
if ($stmt_delete->execute()) {
    // header("Location: ../../html/usuarios.php?status=success&message=" . urlencode("Usuario eliminado exitosamente"));
    $_SESSION['status_message'] = "Usuario eliminado exitosamente.";
    $_SESSION['status_type'] = "success";
    header("Location: ../../views/usuarios.php");
    exit();
} else {
    //Error en la ejecución
    error_log("Error al eliminar usuario de la BD: " . $stmt_delete->error);

    if ($stmt_delete->error == 1451) {
        // header("Location: ../../html/usuario.php?status=error&message=" . urlencode("No se puede eliminar el usuario porque está asociado a otros datos."));
        $_SESSION['status_message'] = "No se puede eliminar el usuario porque está asociado a otros datos.";
        $_SESSION['status_type'] = "error";
        header("Location: ../../views/usuarios.php");
    } else {
        $_SESSION['status_message'] = "Error desconocido al intentar eliminar el usuario.";
        $_SESSION['status_type'] = "error";
        header("Location: ../../views/usuarios.php");
    }
    exit();
}
$stmt_delete->close();
$con->close();
