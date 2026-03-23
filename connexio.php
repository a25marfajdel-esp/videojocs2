<?php
$host = "localhost";
$usuario = "a25marfajdel_a25marfajdel";
$contrasenia = "Lance022006";
$base_de_datos = "a25marfajdel_mysqli";
$mysqli = new mysqli($host, $usuario, $contrasenia, $base_de_datos);
if ($mysqli->connect_errno) {
    echo "Falló la conexión a MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
}
return $mysqli;