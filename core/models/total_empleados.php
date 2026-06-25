<?php
// total_empleados.php o en la parte superior de index.php

// Asegúrate de que la conexión a la base de datos esté activa
if ($con) {
    // Consulta para contar el número de empleados
    $sql_total_empleados = "SELECT COUNT(*) AS total FROM empleados";
    $resultado_total_empleados = mysqli_query($con, $sql_total_empleados);

    $total_empleados = 0;
    if ($resultado_total_empleados) {
        $fila = mysqli_fetch_assoc($resultado_total_empleados);
        $total_empleados = $fila['total'];
    } else {
        error_log("Error en la consulta de total de empleados: " . mysqli_error($con));
    }
}
