<?php

$servidor="localhost";
$usuario="root";
$contrasiña="";
$base="PDOdeveloteca";

try{
    $conexion=new PDO("mysql:host=$servidor;dbname=$base",$usuario,$contrasiña);
    $conexion->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    $sentencia = $conexion->prepare("CALL obtenerNombre()");
    
    $sentencia->execute();

    $sentencia->setFetchMode(PDO::FETCH_ASSOC); 
    $resultado= $sentencia->fetchAll();

    print_r($resultado);

   

} catch (PDOException $error) {
    echo "Error: " . $error->getMessage();
}