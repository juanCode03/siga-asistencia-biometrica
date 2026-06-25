<?php
// total_atiempo_mes.php
if ($con) {
    $sql_atiempo_mes = "SELECT COUNT(DISTINCT E.id_empleado) AS total
                        FROM asistencias A
                        JOIN empleados E ON A.id_empleado = E.id_empleado
                        WHERE A.tipo_registro = 'entrada'
                        AND MONTH(A.fecha) = MONTH(CURDATE())
                        AND YEAR(A.fecha) = YEAR(CURDATE())
                        GROUP BY E.id_empleado
                        HAVING MIN(A.hora_entrada) <= '09:00:00'";
    $resultado_atiempo_mes = mysqli_query($con, $sql_atiempo_mes);
    $total_atiempo_mes = 0;
    if ($resultado_atiempo_mes) {
        $total_atiempo_mes = mysqli_num_rows($resultado_atiempo_mes);
    }
}
?>