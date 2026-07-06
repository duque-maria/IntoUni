<?php

require_once 'constantes.php';

function conectar()
{
    $conexion = mysqli_connect(HOST, USER, PW, BD);

    mysqli_set_charset($conexion, 'utf8mb4');

    if(!$conexion)
    {
        die("Error de conexión: " . mysqli_connect_error());
    }

    return $conexion;
}

?>