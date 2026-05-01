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

$sql = "CREATE TABLE alumnos (
    id INT (4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    correo VARCHAR(100) NOT NULL
)";

if($conexion->query($sql) === TRUE){
    echo "Tabla alumnos creada exitosamente";
}else{
    echo "Error en la creacion de la tabla alumnos: " . $conexion->error;
}


?>