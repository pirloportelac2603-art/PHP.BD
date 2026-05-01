<?php

$servidor="localhost";
$usuario="root";
$contrasiña="";
$base="PDOdeveloteca";

try{
    $conexion=new PDO("mysql:host=$servidor;dbname=$base",$usuario,$contrasiña);
    $conexion->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);

    $sentencia=$conexion->prepare("INSERT INTO alumnos (id,nombre,correo)  
    VALUES (NULL, :nombre, :correo)");

    $sentencia->bindParam(":nombre",$nombre);
    $sentencia->bindParam(":correo",$correo);

    $nombre="Pedro";
    $correo="pedro@gmail.com";
    $sentencia->execute();

    $nombre="Poli";
    $correo="poli@gmail.com";
    $sentencia->execute();

    $nombre="Lucas";
    $correo="lucas@gmail.com";
    $sentencia->execute();

    echo "Datos insertados correctamente";



} catch (PDOException $error){

    echo "Error: " . $error->getMessage();
}
?>