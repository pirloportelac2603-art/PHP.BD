<?php

$servidor="localhost";
$usuario="root";
$contrasiña="";
$base="PDOdeveloteca";

try{
    $conexion=new PDO("mysql:host=$servidor;dbname=$base",$usuario,$contrasiña);
    $conexion->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    $sentencia = $conexion->prepare("UPDATE alumnos SET nombre='denki' WHERE id=1");
    
    $sentencia->execute();
    echo "Dato actualizado correctamente";

} catch (PDOException $error) {
    echo "Error: " . $error->getMessage();
}