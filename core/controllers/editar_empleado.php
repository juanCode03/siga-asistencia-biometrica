<?php
session_start();
// Usar el puente de conexión central para mantener compatibilidad y una sola fuente de conexión
require_once __DIR__ . '/../../puente_conexion.php';

// Verificar que la solicitud sea POST
if ($_SERVER["REQUEST_METHOD"] !== "POST" || ($_POST['action'] ?? '') !== 'edit') {
    // Si no es una solicitud POST o no es para editar, redirigir
    header("Location: ../../html/empleados.php?status=error&message=" . urlencode("Acceso no permitido o acción inválida."));
    exit();
}

// Verificar si la conexión fue exitosa
if (!$con) {
    error_log("Error de conexión en editar_empleado.php (procesamiento POST): " . mysqli_connect_error());
    header("Location: ../../html/empleados.php?status=error&message=" . urlencode("Error interno de la base de datos. Por favor, inténtelo más tarde."));
    exit();
}
// Obtener y sanear los datos del formulario (¡NOMBRES CONSISTENTES Y SANEO CORRECTO!)
$id_empleado_edit = $_POST['id_empleado_edit'] ?? ''; // Campo oculto con el ID a editar
$cedula = trim($_POST['nuevoId'] ?? '');
$nombre_completo = trim($_POST['nuevoNombre'] ?? '');
$id_cargo = $_POST['id_cargo'] ?? '';
$id_departamento = $_POST['id_departamento'] ?? '';
$id_horario = $_POST['id_horario'] ?? '';
$fecha_ingreso = $_POST['miembrodesde'] ?? '';
$contacto = trim($_POST['contacto'] ?? '');
$estado = $_POST['estado'] ?? '';

// Validación de datos (IMPORTANTE RE-VALIDAR EN EL SERVIDOR)
$errores = [];

// Validación del ID de empleado a editar
if (empty($id_empleado_edit) || !filter_var($id_empleado_edit, FILTER_VALIDATE_INT) || (int)$id_empleado_edit <= 0) {
    $errores[] = "ID de empleado para editar no válido.";
}

if (empty($cedula)) {
    $errores[] = "La Cédula es obligatoria.";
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

// Validación específica para ESTADO (ENUM)
$estados_validos = ['activo', 'inactivo'];
if (empty($estado)) {
    $errores[] = "El estado es obligatorio.";
} elseif (!in_array($estado, $estados_validos)) {
    $errores[] = "El estado seleccionado no es válido. Debe ser 'activo' o 'inactivo'.";
}

$sql_update = "UPDATE empleados SET
                    cedula = ?,              
                    nombre_completo = ?,
                    id_cargo = ?,
                    id_departamento = ?,
                    id_horario = ?,
                    fecha_ingreso = ?,
                    contacto = ?,
                    estado = ?
                WHERE
                    id_empleado = ?";

$stmt_update = $con->prepare($sql_update);

if ($stmt_update === FALSE) {
    error_log("Error al preparar la consulta UPDATE en editar_empleado.php: " . $con->error);
    header("Location: ../../html/empleados.php?status=error&message=" . urlencode("Error interno al preparar la operación de base de datos."));
    exit();
}

// 6. Vincular los parámetros (¡TIPOS DE DATOS Y ORDEN CORRECTOS!)
// s(cedula), s(nombre), i(cargo), i(depto), i(horario), s(fecha), s(contacto), s(estado), i(id_empleado_edit)
$stmt_update->bind_param(
    "ssiiisssi",
    $cedula,
    $nombre_completo,
    $id_cargo,
    $id_departamento,
    $id_horario,
    $fecha_ingreso,
    $contacto,
    $estado,
    $id_empleado_edit
);

// 7. Ejecutar la consulta
if ($stmt_update->execute()) {
    header("Location: ../../html/empleados.php?status=success&message=" . urlencode("Empleado actualizado exitosamente."));
    exit();
} else {
    error_log("Error al actualizar empleado en DB: " . $stmt_update->error);

    if ($stmt_update->errno == 1452) { // Error de clave foránea
        header("Location: ../../html/empleados.php?status=error&message=" . urlencode("Error: Uno de los valores seleccionados (Cargo, Departamento, Horario) no es válido."));
    } else {
        header("Location: ../../html/empleados.php?status=error&message=" . urlencode("Error desconocido al actualizar el empleado."));
    }
    exit();
}

// 8. Cerrar la sentencia y la conexión (si no se hizo exit() antes)
$stmt_update->close();
$con->close();
