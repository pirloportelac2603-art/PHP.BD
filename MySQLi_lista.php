<?php

$servidor="localhost";
$usuario="root";
$contraseña="";
$base="develoteca";

$conexion=new mysqli($servidor,$usuario,$contraseña,$base);

if($conexion->connect_error){
    die("Error al conectar: " . $conexion->connect_error);
}


if($_POST){
    //print_r($_POST);   

    $tarea = $_POST["tarea"];
    $stmt=$conexion->prepare("INSERT INTO tareas (id,tarea) values(null, ?)");
    $stmt->bind_param("s", $tarea);
    $stmt->execute();
    header("Location:?");
    
}

if($_GET){
    $id=$_GET["id"];
    $stmt=$conexion->prepare("DELETE FROM tareas WHERE id=? ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location:?");
    
}


$sql= "SELECT * FROM tareas  ORDER BY id ASC";
$resultado=$conexion->query($sql);
$datos=$resultado->fetch_all();

?>