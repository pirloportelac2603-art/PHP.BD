<?php
include "conexion.php";

$sql = "INSERT INTO alumnos (id,nombre, correo) 
VALUES (NULL, 'pilo', 'pilo@gmail.com');";

$sql .= "INSERT INTO alumnos (id,nombre, correo) 
VALUES (NULL, 'mariana', 'pilo@gmail.com');";

$sql .= "INSERT INTO alumnos (id,nombre, correo) 
VALUES (NULL, 'carlos', 'pilo@gmail.com');";


if ($conexion->multi_query($sql) === TRUE) {
    $id_alumno = $conexion->insert_id;
    echo "Alumnos insertados exitosamente con el id: " . $id_alumno;
} else {
    echo "Error en la insercion de alumnos: " . $conexion->error;
}
$conexion->close();
