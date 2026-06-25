<?php
// total_atiempo_hoy.php
if ($con) {
    $sql_atiempo_hoy = "SELECT COUNT(DISTINCT E.id_empleado) AS total
                        FROM asistencias A
                        JOIN empleados E ON A.id_empleado = E.id_empleado
                        WHERE A.tipo_registro = 'entrada'
                        AND A.fecha = CURDATE()
                        GROUP BY E.id_empleado
                        HAVING MIN(A.hora_entrada) <= '09:00:00'";
    $resultado_atiempo_hoy = mysqli_query($con, $sql_atiempo_hoy);
    $total_atiempo_hoy = 0;
    if ($resultado_atiempo_hoy) {
        $total_atiempo_hoy = mysqli_num_rows($resultado_atiempo_hoy);
    }
}
