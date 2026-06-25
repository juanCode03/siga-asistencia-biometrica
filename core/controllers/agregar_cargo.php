<?php
include("../config/connection.php");

// Verificar que la consulta sea POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    // Si no es ina consulta POST, redirigir o mostrar un error
    header("Location: ../../views/cargo.php?status=error&message=Acceso no permitido directamente.");
    exit();
}

// Verificar si la conexión fue exitosa
if (!$con) {
    error_log("Error en la conexión: " . mysqli_connect_error());
    header("Location: ../../views/cargo.php?status=error&message=Error en la conexión a la base de datos.");
    exit();
}

// Obtener los datos del formulario
$cargo = trim($_POST['nombre_cargo'] ?? '');

$sql = "INSERT INTO cargos (nombre_cargo) VALUES (?)";

$stmt = $con->prepare($sql);

if ($stmt === FALSE) {
    error_log("Error al preparar la consulta INSERT:" . $con->error);
    header("Location: ../../views/cargo.php?status=error&message=Error al preparar la consulta.");
    exit();
}

$stmt->bind_param("s", $cargo);

if ($stmt->execute()) {
    // header("Location: ../html/cargo.php?status=success&message=Cargo agregado exitosamente.");
    $_SESSION['status_message'] = "Cargo agregado exitosamente.";
    $_SESSION['status_type'] = "success";
    header("Location: ../../views/cargo.php");
    exit();
} else {
    error_log("Error al ejecutar la consulta INSERT:" . $stmt->error);
    // header("Location: ../html/cargo.php?status=error&message=Error al agregar el cargo.");
    $_SESSION['status_message'] = "Error al agregar el cargo.";
    $_SESSION['status_type'] = "error";
    header("Location: ../../views/cargo.php");
    exit();
}
$stmt->close();
$con->close();
