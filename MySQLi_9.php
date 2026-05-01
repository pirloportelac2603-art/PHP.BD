<?php
include("conexion.php");
$sql="DELETE FROM alumnos Where id>6";

if($conexion->query($sql)==true){
    echo "Se ha eliminado un registro";
}else{
    echo "Error al eliminar el registro". $conexion->error;
}
$conexion->close();
?>