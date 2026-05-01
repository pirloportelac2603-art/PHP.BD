<?php

$servidor = "localhost";
$usuario = "root";
$contrasiña = "";
$base = "PDOdeveloteca";


$conexion = new PDO("mysql:host=$servidor; dbname=$base", $usuario, $contrasiña);
$conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($_POST) {
print_r($_POST);
$sentencia=$conexion->prepare("INSERT INTO tareas (id,tarea) VALUES  (NULL,:tarea)");
$sentencia->bindParam(':tarea',$tarea);
$tarea=$_POST['tarea'];
$sentencia->execute();
echo("Tarea agregada <br/>");
header("Location:?");
}

if ($_GET) {
print_r($_GET);
$sentencia=$conexion->prepare("DELETE FROM tareas WHERE id=:id");
$sentencia->bindParam(':id',$id);
$id=$_GET['id'];
$sentencia->execute();
echo("Tarea eliminada <br/>");
header("Location:?");
}



$sentencia = $conexion->prepare("SELECT id, tarea FROM tareas");
$sentencia->execute();
$resultado = $sentencia->setFetchMode(PDO::FETCH_ASSOC);
$datos= $sentencia->fetchAll();
