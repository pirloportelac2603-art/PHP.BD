<?php

$servidor = 'localhost';
$usuario = 'root';
$password = '';
$base_de_datos = "develoteca";

$conexion = new mysqli($servidor, $usuario, $password, $base_de_datos);

$resultado = $conexion->query("CALL obtenerNombre()");

while($fila = $resultado->fetch_assoc()){
    echo "DATO: " . $fila["dato"] . "<br/>";
}
?>