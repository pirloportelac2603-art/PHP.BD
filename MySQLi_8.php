<?php
include "conexion.php";

$sql="SELECT * FROM alumnos Where id>1 order by id desc"; //de manera desendiente

$resultado=$conexion->query($sql);

if($resultado->num_rows>0){
    echo "<table>";
    echo "<tr>";
    echo "<th>ID</th>";
    echo "<th>NOMBRE</th>";
    echo "<th>CORREO</th>";
    echo "</tr>";
    while($fila=$resultado->fetch_assoc()){
        echo "<tr>";
        echo "<td>" . $fila["id"] . "</td>";
        echo "<td>" . $fila["nombre"] . "</td>";
        echo "<td>" . $fila["correo"] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}
?>