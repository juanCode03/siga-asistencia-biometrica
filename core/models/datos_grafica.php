<?php
// Usar puente de conexión central y evitar cache
require_once __DIR__ . '/../../puente_conexion.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');

$datos = [
    'labels' => [],
    'a_tiempo' => [],
    'tarde' => []
];

if ($conexion) {
    // Consulta para obtener los datos por mes
    $sql = "SELECT
                DATE_FORMAT(fecha, '%Y-%m') AS mes,
                COUNT(CASE WHEN hora_entrada <= '09:00:00' THEN 1 END) AS a_tiempo,
                COUNT(CASE WHEN hora_entrada > '09:00:00' THEN 1 END) AS tarde
            FROM
                asistencias
            WHERE
                tipo_registro = 'entrada'
            GROUP BY
                mes
            ORDER BY
                mes";
    
    $resultado = $conexion->query($sql);

    if ($resultado) {
        $meses = ['01' => 'Enero', '02' => 'Febrero', '03' => 'Marzo', '04' => 'Abril', '05' => 'Mayo', '06' => 'Junio', '07' => 'Julio', '08' => 'Agosto', '09' => 'Septiembre', '10' => 'Octubre', '11' => 'Noviembre', '12' => 'Diciembre'];
        
        while ($fila = $resultado->fetch_assoc()) {
            $mes_numero = substr($fila['mes'], 5, 2);
            $datos['labels'][] = $meses[$mes_numero];
            $datos['a_tiempo'][] = (int)$fila['a_tiempo'];
            $datos['tarde'][] = (int)$fila['tarde'];
        }
        $resultado->free();
    }
}

echo json_encode($datos);
if (isset($conexion) && $conexion) $conexion->close();
?>