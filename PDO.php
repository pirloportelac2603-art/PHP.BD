<?php

$servidor="localhost";
$usuario="root";
$contrasiña="";

try{
    $conexion=new PDO ("mysql:host=$servidor", $usuario, $contrasiña);

    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Conexion exitosa";
} catch (PDOException $error){
    echo "Error: " . $error->getMessage();
}
?>