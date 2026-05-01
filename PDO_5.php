<?php

$servidor="localhost";
$usuario="root";
$contrasiña="";
$base="PDOdeveloteca";

try{
    $conexion=new PDO("mysql:host=$servidor;dbname=$base",$usuario,$contrasiña);
    $conexion->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    echo "Conexion exitosa";
    
    $conexion->beginTransaction(); //permite realizar cambios en la base de datos y si hay un error,
    //se deshacen todos los cambios
    $sql="INSERT INTO alumnos (id,nombre, correo) 
    values (null,'Pilo','pilo@gmail.com')";
    $conexion->exec($sql);

    $sql="INSERT INTO alumnos (id,nombre, correo) 
    values (null,'Ana','ana@gmail.com')";
    $conexion->exec($sql);
    
    $sql="INSERT INTO alumnos (id,nombre, correo) 
    values (null,'Lucas','lucas@gmail.com')";
    $conexion->exec($sql);
    $conexion->commit(); // confirma la transaccion

    echo "Transaccion realizada correctamente";


} catch (PDOException $error){

    $conexion->rollBack(); //deshace la transaccion si hay un error
    echo "Error: " . $error->getMessage();
}
?>