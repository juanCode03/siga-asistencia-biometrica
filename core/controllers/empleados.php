<?php
session_start();
include("../config/connection.php");

// Verificar que la solicitud sea POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    // Si no es una solicitud POST, redirigir o mostrar un error
    header("Location: ../../views/empleados.php?status=error&message=Acceso no permitido directamente.");
    exit();
}

// Verificar si la conexión fue exitosa
if (!$con) {
    error_log("Error de conexión: " . mysqli_connect_error());
    // header("Location: ../../views/empleados.php?status=error&message=Error interno de base de datos.");
    $_SESSION['status_message'] = "Error interno de la base de datos.";
    $_SESSION['status_type'] = "error";
    header("Location: ../../views/empleados.php");
    exit();
}

// Obtener y sanear los datos del formulario
$cedula = trim($_POST['nuevoId'] ?? '');
$nombre_completo = trim($_POST['nuevoNombre']) ?? '';
$id_cargo = $_POST['id_cargo'] ?? '';
$id_departamento = $_POST['id_departamento'] ?? '';
$id_horario = $_POST['id_horario'] ?? '';
$fecha_ingreso = $_POST['miembrodesde'] ?? '';
$contacto = trim($_POST['contacto']) ?? '';
$estado = $_POST['estado'] ?? '';

$id_empleado_edit = filter_var($_POST['id_empleado_edit'] ?? '', FILTER_VALIDATE_INT);

$errores = [];

// Validaciones básicas
// Validación del ID de empleado a editar
// if (empty($id_empleado_edit) || !filter_var($id_empleado_edit, FILTER_VALIDATE_INT) || (int)$id_empleado_edit <= 0) {
//     $errores[] = "ID de empleado para editar no válido.";
// }

if (empty($cedula)) {
    $errores[] = "La Cédula es obligatoria.";
} elseif (!preg_match("/^[0-9]{8}$/", $cedula)) { // Ejemplo: 8 dígitos numéricos
    $errores[] = "La Cédula debe contener solo dígitos y tener 8 caracteres.";
}
// Puedes añadir validación para formato de cédula si es necesario (ej. solo números, longitud)

if (empty($nombre_completo)) {
    $errores[] = "El nombre completo es obligatorio.";
}
if (empty($id_cargo) || !filter_var($id_cargo, FILTER_VALIDATE_INT) || (int)$id_cargo <= 0) {
    $errores[] = "Debe seleccionar un cargo válido.";
}
if (empty($id_departamento) || !filter_var($id_departamento, FILTER_VALIDATE_INT) || (int)$id_departamento <= 0) {
    $errores[] = "Debe seleccionar un departamento válido.";
}
if (empty($id_horario) || !filter_var($id_horario, FILTER_VALIDATE_INT) || (int)$id_horario <= 0) {
    $errores[] = "Debe seleccionar un horario válido.";
}
if (empty($fecha_ingreso)) {
    $errores[] = "La fecha de ingreso es obligatoria.";
}
// Validación específica para CONTACTO (número de teléfono)
if (empty($contacto)) {
    $errores[] = "El número de contacto es obligatorio.";
} elseif (!preg_match("/^[0-9]{7,15}$/", $contacto)) { // Ejemplo: 7 a 15 dígitos numéricos
    $errores[] = "El número de contacto debe contener solo dígitos y tener una longitud válida (ej. 7 a 15 dígitos).";
}

// Si hay errores en las validaciones básicas
if (!empty($errores)) {
    // header("Location: ../html/empleados.php?status=error&message=" . urlencode(implode(" ", $errores)));
    $_SESSION['status_message'] = implode(" ", $errores);
    $_SESSION['status_type'] = "error";
    header("Location: ../../views/empleados.php");
    exit();
}

if ($id_empleado_edit) {
    // --- LÓGICA DE EDICIÓN ---
    $sql_update = "UPDATE empleados SET cedula = ?, nombre_completo = ?, id_cargo = ?, id_departamento = ?, id_horario = ?, fecha_ingreso = ?, contacto = ?, estado = ? WHERE id_empleado = ?";
    $stmt_update = $con->prepare($sql_update);

    if ($stmt_update === FALSE) {
        error_log("Error al preparar la consulta UPDATE en editar_empleado.php: " . $con->error);
        header("Location: ../../views/empleados.php?status=error&message=" . urlencode("Error interno al preparar la consulta de base de datos."));
            exit();
    }

    // Vincular los parámetros
    $stmt_update->bind_param("ssiiisssi", $cedula, $nombre_completo, $id_cargo, $id_departamento, $id_horario, $fecha_ingreso, $contacto, $estado, $id_empleado_edit);

    //Vincular la consulta
    if ($stmt_update->execute()) {
        // header("Location: ../html/empleados.php?status=success&message=" . urlencode("Empleado actualizado exitosamente."));
        $_SESSION['status_message'] = "Empleado actualizado exitosamente.";
        $_SESSION['status_type'] = "success";
        header("Location: ../../views/empleados.php");
        exit();
    } else {
        error_log("Error al actualizar empleado en BD: " . $stmt_update->error);

        if ($stmt_update->errno == 1452) {
            // header("Location: ../html/empleados.php?status=error&message=" . urlencode("Error: Uno de los valores seleccionados (Cargo, Departamento, Horario) no es válido."));
            $_SESSION['status_message'] = "Error: Uno de los valores seleccionados (Cargo, Departamento, Horario) no es válido.";
            $_SESSION['status_type'] = "error";
            header("Location: ../../views/empleados.php");
        } else {
            $_SESSION['status_message'] = "Error desconocido al actualizar el empleado.";
            $_SESSION['status_type'] = "error";
            header("Location: ../../views/empleados.php");
        }
        exit();
    }
    $stmt_update->close();
} else {
    // --- LÓGICA DE CREACIÓN DE NUEVO EMPLEADO ---

    // Verificar si la cédula ya ha sido registrada
    $check_empleado_stmt = $con->prepare("SELECT id_empleado FROM empleados WHERE cedula = ?");
    if ($check_empleado_stmt === FALSE) {
        error_log("Error al preparar la consulta de verificación de existencia: " . $con->error);
        // header("Location: ../html/empleados.php?status=error&message=" . urlencode("Error Interno al verificar cédula existente."));
        $_SESSION['status_message'] = "Error Interno al verificar cédula existente.";
        $_SESSION['status_type'] = "error";
        header("Location: ../../views/empleados.php");
        exit();
    }
    $check_empleado_stmt->bind_param("s", $cedula);
    $check_empleado_stmt->execute();
    $check_empleado_stmt->store_result();

    if ($check_empleado_stmt->num_rows > 0) {
        $check_empleado_stmt->close();
        $con->close();
        // header("Location: ../html/empleados.php?status=error&message=" . urlencode("La cédula '{$cedula}' ya está registrada. Por favor, verifique la cédula."));
        $_SESSION['status_message'] = "La cédula '{$cedula}' ya está registrada. Por favor, verifique la cédula.";
        $_SESSION['status_type'] = "error";
        header("Location: ../../views/empleados.php");
        exit();
    }
    $check_empleado_stmt->close();

    $sql = "INSERT INTO empleados (cedula, nombre_completo, id_cargo, id_departamento, id_horario, fecha_ingreso, contacto, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $con->prepare($sql);

    if ($stmt === FALSE) {
        error_log("Error al prepara la consulta INSERT: " . $con->error);
        // header("Location: ../html/empleados.php?status=error&message=" . urlencode("Error interno al preparar la operación de creación."));
        $_SESSION['status_message'] = "Error interno al preparar la operación de creación.";
        $_SESSION['status_type'] = "error";
        header("Location: ../../views/empleados.php");
        exit();
    }

    $stmt->bind_param("ssiiisss", $cedula, $nombre_completo, $id_cargo, $id_departamento, $id_horario, $fecha_ingreso, $contacto, $estado);

    if ($stmt->execute()) {
        // header("Location: ../html/empleados.php?status=success&message=" . urlencode("Empleado registrado exitosamente."));
        $_SESSION['status_message'] = "Empleado registrado exitosamente.";
        $_SESSION['status_type'] = "success";
        header("Location: ../../views/empleados.php");
        exit();
    } else {
        error_log("Error al insertar empleado en DB: " . $stmt->error);
        if ($stmt->errno == 1452) {
            // header("Location: ../../html/empleados.php?status=error&message=" . urlencode("Error desconocido al actualizar el empleado."));
            $_SESSION['status_message'] = "Error: Uno de los valores seleccionados (Cargo, Departamento, Horario) no es válido.";
            $_SESSION['status_type'] = "error";
            header("Location: ../../views/empleados.php");
            exit();
        } else {
            // header("Location: ../../html/empleados.php?status=error&message=" . urlencode("Error desconocido al registrar el empleado."));
            $_SESSION['status_message'] = "Error desconocido al registrar el empleado.";
            $_SESSION['status_type'] = "error";
            header("Location: ../../views/empleados.php");
            exit();
        }
        exit();
    }
    $stmt->close();
}
$con->close();
