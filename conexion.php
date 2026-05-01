<?php
$servidor = 'localhost';
$usuario = 'root';
$password = '';
$base_de_datos = "develoteca";

$conexion = new mysqli($servidor, $usuario, $password, $base_de_datos);

if($conexion->connect_error){
    die("Error en la conexion: " . $conexion->connect_error);
}

echo "Conexion exitosa";
?>