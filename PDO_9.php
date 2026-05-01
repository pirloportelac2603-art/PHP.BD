<?php

$servidor="localhost";
$usuario="root";
$contrasiña="";
$base="PDOdeveloteca";

try{
    $conexion=new PDO("mysql:host=$servidor;dbname=$base",$usuario,$contrasiña);
    $conexion->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    $sentencia = $conexion->prepare("SELECT * FROM alumnos WHERE id>2 ORDER BY nombre DESC ");
    
    $sentencia->execute();

    $sentencia->setFetchMode(PDO::FETCH_ASSOC);//trae la informacion en formato de array asociativo
    $resultado= $sentencia->fetchAll();

    //print_r($resultado);

    foreach ($resultado as $registro) {
        echo "id: " . $registro['id'] . "<br>";
        echo "nombre: " . $registro['nombre'] . "<br>";
        echo "correo: " . $registro['correo'] . "<br><br>";
    }

} catch (PDOException $error) {
    echo "Error: " . $error->getMessage();
}