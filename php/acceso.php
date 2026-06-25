<?php
session_start(); // Siempre al inicio de cualquier archivo que use sesiones

// Si el usuario no está logueado, redirigir al login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    // Redirigir al login centralizado en `views` (ruta corregida)
    header("Location: ../views/login.php?status=error&message=" . urlencode("Por favor, inicie sesión para acceder."));
    exit();
}


if (!isset($con) || !$con) {
    // En caso de error de DB redirigimos al login con un mensaje de error breve
    header("Location: ../views/login.php?status=error&message=" . urlencode("Error de base de datos."));
    exit();
}

// 1. Obtener el rol y el ID de departamento del usuario desde la sesión
$user_rol = $_SESSION['user_rol'];
$user_department_id = $_SESSION['user_department_id'];

// 2. Construir la consulta SQL dinámicamente
// Si el rol es 1 (Administrador), muestra todos los empleados.
// Si no, solo muestra los de su departamento.
$sql_empleados = "SELECT e.id_empleado, e.nombre, e.apellido, d.nombre_departamento 
                  FROM empleados e 
                  JOIN departamentos d ON e.id_departamento = d.id_departamento";

// Reemplaza '1' por el ID de rol de administrador en tu base de datos
if ($user_rol != 1) {
    // Si no es administrador, añade la condición de filtro por departamento
    $sql_empleados .= " WHERE e.id_departamento = ?";
}

$sql_empleados .= " ORDER BY e.nombre ASC";

$stmt_empleados = $con->prepare($sql_empleados);

if ($stmt_empleados === FALSE) {
    error_log("Error al preparar SELECT de empleados: " . $con->error);
    header("Location: ../html/error.html?message=" . urlencode("Error interno del servidor."));
    exit();
}

// 3. Vincular el parámetro si es necesario
if ($user_rol != 1) {
    $stmt_empleados->bind_param("i", $user_department_id);
}

// 4. Ejecutar la consulta y obtener los resultados
$stmt_empleados->execute();
$result_empleados = $stmt_empleados->get_result();

$empleados = [];
if ($result_empleados->num_rows > 0) {
    while ($row = $result_empleados->fetch_assoc()) {
        $empleados[] = $row;
    }
}

$stmt_empleados->close();
$con->close();