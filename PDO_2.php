<?php

$servidor="localhost";
$usuario="root";
$contrasiña="";
$base="PDOdeveloteca";

try{
    $conexion=new PDO ("mysql:host=$servidor;dbname=$base", $usuario, $contrasiña,);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conexion exitosa";
    
    $sql="CREATE TABLE alumnos (
    id int(6) unsigned AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    correo VARCHAR(50))";
    $conexion->exec($sql);
    echo "Tabla creada correctamente";

} catch (PDOException $error){
    echo "Error: " . $error->getMessage();
}
?>
