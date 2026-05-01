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

$sql = "INSERT INTO alumnos (id,nombre, correo) 
VALUES (NULL, 'camila', 'camila@gmail.com')";

if($conexion->query($sql) === TRUE){
    echo "Alumno insertado exitosamente";
}else{
    echo "Error en la insercion de alumno: " . $conexion->error;
}
$conexion->close();
?>