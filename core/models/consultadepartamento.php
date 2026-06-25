<?php
// Obtener datos de la tabla departamentos
$departamentos = [];

$query_departamentos = "SELECT id_departamento, nombre_departamento FROM departamentos ORDER BY nombre_departamento ASC";
$result_departamentos = $con->query($query_departamentos);

if ($result_departamentos) {
    while ($row = $result_departamentos->fetch_assoc()) {
        $departamentos[] = $row;
    }
    $result_departamentos->free();
} else {
    error_log("Error al obtener departamentos: " . $con->error);
    // En producción: die("Error interno al cargar los departamentos.");
}
