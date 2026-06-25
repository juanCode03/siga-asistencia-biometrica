<?php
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
