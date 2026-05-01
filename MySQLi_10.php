<?php
include("conexion.php");

$sql="UPDATE alumnos SET nombre='poli' WHERE id=3";

if($conexion->query($sql)==true){
    echo "El registro se ha modificado exitosamente";
}else{
    echo "Error al modificar el registro: " . $conexion->error;
}
$conexion->close();
?>