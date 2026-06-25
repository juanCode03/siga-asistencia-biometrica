<?php
// Obtener datos de la tabla Horarios
$horarios = [];

$query_horarios = "SELECT id_horario, hora_entrada, hora_salida FROM horarios ORDER BY hora_entrada, hora_salida ASC";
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
?>