<?php

$servidor="localhost";
$usuario="root";
$contrasiña="";

try{
    $conexion=new PDO ("mysql:host=$servidor", $usuario, $contrasiña);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conexion exitosa";
    
    $sql="CREATE DATABASE PDOdeveloteca";
    $conexion->exec($sql);
    echo "Base de datos creada correctamente";

} catch (PDOException $error){
    echo "Error: " . $error->getMessage();
}
?>