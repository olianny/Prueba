<?php
$conexion = new mysqli("localhost", "root", "", "encuesta_db");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");
?>