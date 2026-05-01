<?php

$servidor="localhost";
$usuario="root";
$contrasiña="";
$base="PDOdeveloteca";

try{
    $conexion=new PDO ("mysql:host=$servidor;dbname=$base", $usuario, $contrasiña,);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conexion exitosa";
    
    $sql="INSERT INTO alumnos (id,nombre, correo) 
    values (null,'Pilo','pilo@gmail.com')";

    $conexion->exec($sql);
    echo "Datos insertados correctamente";

} catch (PDOException $error){
    echo "Error: " . $error->getMessage();
}
?>