<?php
include "conexion.php";

//prepara una sentencia
$instruccion = $conexion->prepare("INSERT INTO alumnos (id, nombre, correo) VALUES (NULL, ?, ?)");

$instruccion->bind_param("ss", $nombre, $correo);
$nombre = "juan";
$correo = "Juan@gmail.com";
$instruccion->execute();

$nombre = "maria";
$correo = "maria@gmail.com";
$instruccion->execute();

$nombre = "carlos";
$correo = "carlos@gmail.com";
$instruccion->execute();





$conexion->close();
?>