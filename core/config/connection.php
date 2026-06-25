<?php

function connection()
{
    $host = "localhost";
    $user = "root";
    $pass = "";
    $bd = "corpoguaica_asistencia";


    // Primera conexión al servidor MySQL
    $connect = mysqli_connect($host, $user, $pass);

    // Verifica si la conexión al servidor fue exitosa
    if (!$connect) {
        // Mejorar el manejo de errores para producción
        die("Error al conectar con el servidor MySQL: " . mysqli_connect_error());
    }

    // Selecciona la base de datos
    $select_db = mysqli_select_db($connect, $bd);

    // Verifica si la selección de la base de datos fue exitosa
    if (!$select_db) {
        // Mejorar el manejo de errores para producción
        die("Error al seleccionar la base de datos " . $bd . ": " . mysqli_error($connect));
    }

    return $connect;
}

$con = connection();
