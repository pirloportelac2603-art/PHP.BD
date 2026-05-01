<?php
$servidor = 'localhost';
$usuario = 'root';
$password = '';

$conexion = new mysqli($servidor, $usuario, $password);
if($conexion->connect_error){
    die("Error en la conexion: " . $conexion->connect_error);
}
echo "Conexion exitosa";
?>