<?php
include("../config/connection.php");
// Obtener las opciones de la tabla cargos
$cargos = [];

$query = "SELECT id_cargo,nombre_cargo FROM cargos ORDER BY nombre_cargo ASC";
$result = $con->query($query);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $cargos[] = $row; // Almacena cada categoría en el array
    }
    $result->free(); // Libera la memoria del resultado
} else {
    error_log("Error al obtener categorías: " . $con->error);
    die("Error interno al cargar las categorías. Por favor, inténtelo más tarde.");
}

// Obtener datos de la tabla departamentos
$departamentos = [];

$query_departamentos = "SELECT id_departamento, nombre_departamento FROM departamentos ORDER BY nombre_departamento ASC";
$result_departamentos = $con->query($query_departamentos);

if ($result_departamentos) {
    while ($row = $result_departamentos->fetch_assoc()) {
        $departamentos[] = $row;
    }
} else {
    error_log("Error al obtener departamentos: " . $con->error);
    // En producción: die("Error interno al cargar los departamentos.");
}

// Obtener datos de la tabla Horarios
$horarios = [];

$query_horarios = "SELECT id_horario, hora_entrada, hora_salida, descripcion FROM horarios ORDER BY hora_entrada, hora_salida, descripcion ASC";
$result_horarios = $con->query($query_horarios);

if ($result_horarios) {
    while ($row = $result_horarios->fetch_assoc()) {
        $horarios[] = $row;
    }
    $result_horarios->free();
} else {
    error_log("Error al obtener horarios: " . $con->error);
    // En producción: die("Error interno al cargar los horarios.");
}
$con->close();
?>