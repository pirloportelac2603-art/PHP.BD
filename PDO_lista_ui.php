<?php
include("PDO_lista.php");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="styles.css" type="text/css" rel="stylesheet">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <b>Nombre de la tarea</b>
        <input class="input" type="text" name="tarea" id="" placeholder="Ingrese la tarea">
        <input class="btn" type="submit" value="Agregar">  
        <br/><br/>

        <table>
            <thead>
                    <th>ID</th>
                    <th>Tarea</th>
                    <th>Acción</th>
            </thead>
            <tbody>
                <?php foreach ($datos as $dato){?>
                <tr>
                    <td><?php echo $dato['id'] ?></td>
                    <td><?php echo $dato['tarea'] ?></td>
                    <td class="delete"><a href="?id=<?php echo $dato['id'];?>">Eliminar</a></td>
                </tr>
                <?php }?>
            </tbody>
        </table>
    </form>
</body>
</html>