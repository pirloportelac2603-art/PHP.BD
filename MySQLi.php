<?php
$servidor = 'localhost';
$usuario = 'root';
$password = '';

$conexion = new mysqli($servidor, $usuario, $password);
if($conexion->connect_error){
    die("Error en la conexion: " . $conexion->connect_error);
}
echo "Conexion exitosa";

$sql = "CREATE DATABASE develoteca";

if($conexion->query($sql) === TRUE){
    echo "Base de datos creada exitosamente";
}else{
    echo "Error en la creacion de la base de datos: " . $conexion->error;
}
?>