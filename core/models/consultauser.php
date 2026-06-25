<?php
// Incluir puente de conexión central (proporciona `$con` y `$conexion`)
require_once __DIR__ . '/../../puente_conexion.php';

$roles = [];

$query = "SELECT id_rol,nombre_rol FROM roles ORDER BY nombre_rol ASC";
$result = $con->query($query);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $roles[] = $row;
    }
    $result->free();
} else {
    error_log("Error al obtener Roles: " . $con->error);
    die("Error interno al cargar los roles. Por favor, inténtelo más tarde.");
}
