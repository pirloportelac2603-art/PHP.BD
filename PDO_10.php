<?php

$servidor="localhost";
$usuario="root";
$contrasiña="";
$base="PDOdeveloteca";

try{
    $conexion=new PDO("mysql:host=$servidor;dbname=$base",$usuario,$contrasiña);
    $conexion->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    $sentencia = $conexion->prepare("DELETE  FROM alumnos WHERE id=2 ");
    $sentencia->execute();
    
    echo "Datos eliminados correctamente del id: 2";

} catch (PDOException $error) {
    echo "Error: " . $error->getMessage();
}