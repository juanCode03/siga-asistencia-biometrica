<?php
// total_tarde_hoy.php
if ($con) {
    $sql_tarde_hoy = "SELECT COUNT(DISTINCT E.id_empleado) AS total
                      FROM asistencias A
                      JOIN empleados E ON A.id_empleado = E.id_empleado
                      WHERE A.tipo_registro = 'entrada'
                      AND A.fecha = CURDATE()
                      GROUP BY E.id_empleado
                      HAVING MIN(A.hora_entrada) > '09:00:00'";
    $resultado_tarde_hoy = mysqli_query($con, $sql_tarde_hoy);
    $total_tarde_hoy = 0;
    if ($resultado_tarde_hoy) {
        $total_tarde_hoy = mysqli_num_rows($resultado_tarde_hoy);
    }
}
