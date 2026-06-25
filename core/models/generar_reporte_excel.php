<?php

// Gernerar reporte en excel
include("../config/acceso_alls.php");

if (!$con) {
    die("Error de conexión a la base de datos.");
}
$id_empleado = $_GET['id_empleado'] ?? null;
$periodo = $_GET['periodo'] ?? 'semana'; // 'semana' o 'mes'
// $fecha_actual = date('Y-m-d');

if (!$id_empleado) {
    die("ID de empleado no proporcionado.");
}

//1. Obtener el nombre y cédula del empleado para el encabezado del reporte
$sql_nombre = "SELECT nombre_completo, cedula FROM empleados WHERE id_empleado = ?";
$stmt_nombre = mysqli_prepare($con, $sql_nombre);
if (!$stmt_nombre) {
    error_log("Error al preparar la consulta de nombre: " . mysqli_error($con));
    die("Error interno: Problema con la base de datos.");
}
mysqli_stmt_bind_param($stmt_nombre, 'i', $id_empleado);
mysqli_stmt_execute($stmt_nombre);
$result_nombre = mysqli_stmt_get_result($stmt_nombre);
$empleado = mysqli_fetch_assoc($result_nombre);
$nombre_completo = $empleado['nombre_completo'] ?? 'Desconocido';
$cedula = $empleado['cedula'] ?? 'Desconocida';
mysqli_stmt_close($stmt_nombre);

//2. Obtener las fechas de inicio y fin del periodo seleccionado
$sql_asistencia = "";
$nombre_archivo = "$nombre_completo - Reporte de Asistencia ($periodo)";

switch ($periodo) {
    case 'semana':
        // Usar los últimos 7 días (incluye la fecha actual).
        // Agrupamos por fecha para obtener la primera hora_entrada y la última hora_salida del día
        $sql_asistencia = "SELECT fecha,
                            MIN(hora_entrada) AS hora_entrada,
                            MAX(hora_salida) AS hora_salida
                            FROM asistencias
                            WHERE id_empleado = ? 
                            AND fecha BETWEEN DATE_SUB(CURDATE(), INTERVAL 6 DAY) AND CURDATE()
                            GROUP BY fecha
                            ORDER BY fecha DESC";
        break;
    case 'mes':
        // Agrupar por fecha para obtener la primera entrada y la última salida del mes por día
        $sql_asistencia = "SELECT fecha,
                            MIN(hora_entrada) AS hora_entrada,
                            MAX(hora_salida) AS hora_salida
                            FROM asistencias
                            WHERE id_empleado = ? 
                            AND fecha BETWEEN DATE_FORMAT(CURDATE(), '%Y-%m-01') AND CURDATE()
                            GROUP BY fecha
                            ORDER BY fecha DESC";
        break;
    default:
        die("Periodo no válido. Use 'semana' o 'mes'.");
}

// 3. Ejecutar la consulta de asistencias
$stmt_asistencia = mysqli_prepare($con, $sql_asistencia);
if (!$stmt_asistencia) {
    error_log("Error al preparar la consulta de asistencias: " . mysqli_error($con));
    die("Error interno: Problema con la base de datos.");
}
mysqli_stmt_bind_param($stmt_asistencia, "i", $id_empleado);
mysqli_stmt_execute($stmt_asistencia);
$result_asistencia = mysqli_stmt_get_result($stmt_asistencia);

// 4. Configurar las cabeceras para la descarga del archivo Excel (CSV)
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $nombre_archivo . '.csv"');

// 5. Crear un puntero de salida y escribir los datos
$output = fopen('php://output', 'w');

// Escribir BOM UTF-8 para compatibilidad con Excel
echo "\xEF\xBB\xBF";

// Encabezados del reporte (líneas informativas)
// Usamos ';' como separador para compatibilidad regional con Excel
fputcsv($output, ["REPORTE DE ASISTENCIA - " . $nombre_completo], ';');
fputcsv($output, ["Cédula: " . $cedula], ';');
fputcsv($output, ["Periodo: " . ucfirst($periodo)], ';');
fputcsv($output, [] , ';'); // Línea en blanco

// Cabecera de la tabla de datos
fputcsv($output, ['Fecha', 'Hora de Entrada', 'Hora de Salida', 'Estado'], ';');

// Variables para totales
$total_filas = 0;
$total_atiempo = 0;
$total_tarde = 0;
$total_sin_salida = 0;

// Escribir los datos de la asistencia
while ($row = mysqli_fetch_assoc($result_asistencia)) {
    $total_filas++;
    $fecha_raw = $row['fecha'];
    $hora_entrada = $row['hora_entrada'];
    $hora_salida = $row['hora_salida'];

    // Formatear fecha y horas para salida legible
    $fecha = $fecha_raw ? date('d/m/Y', strtotime($fecha_raw)) : '';
    $he = $hora_entrada ? date('H:i:s', strtotime($hora_entrada)) : '';
    $hs = $hora_salida ? date('H:i:s', strtotime($hora_salida)) : '';

    // Determinar estado
    $estado = '';
    if (empty($he)) {
        $estado = 'SIN ENTRADA';
    } else {
        if (empty($hs)) {
            $estado = 'FALTA SALIDA';
            $total_sin_salida++;
        }
        // Comparar hora de entrada con límite '09:00:00'
        if (!empty($he)) {
            if ($he <= '09:00:00') {
                $estado = ($estado ? $estado . ' / ' : '') . 'A TIEMPO';
                $total_atiempo++;
            } else {
                $estado = ($estado ? $estado . ' / ' : '') . 'TARDE';
                $total_tarde++;
            }
        }
    }

    fputcsv($output, [$fecha, $he, $hs, $estado], ';');
}

// Línea en blanco y totales
fputcsv($output, [] , ';');
fputcsv($output, ['Totales'], ';');
fputcsv($output, ['Total días', $total_filas], ';');
fputcsv($output, ['A tiempo', $total_atiempo], ';');
fputcsv($output, ['Tarde', $total_tarde], ';');
fputcsv($output, ['Falta salida', $total_sin_salida], ';');

fclose($output);
mysqli_stmt_close($stmt_asistencia);
mysqli_close($con);
exit();
