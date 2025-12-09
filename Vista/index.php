<?php

include "../Datos/Conexion.php";
include "../Datos/Paciente.php";

$p = new Paciente();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="formulario.php">Nuevo</a>
    <table border="1">
        <tr>
            <th>Id</th>
            <th>Nombres</th>
            <th>Apellidos</th>
            <th>Edad</th>
            <th></th>
            <th></th>
        </tr>
        <?php foreach ($p->listar() as $paciente) {?>
            <tr>
                <td><?php echo $paciente->id?></td>
                <td><?php echo $paciente->nombres?></td>
                <td><?php echo $paciente->apellidos?></td>
                <td><?php echo $paciente->edad?></td>
                <td><a href="formulario.php?<?php echo http_build_query([
                    'id' => $paciente->id,
                    'metodo' => 'actualizar'
                ])?>">Actualizar</a></td>
                <td><a href="formulario.php?<?php echo http_build_query([
                    'id' => $paciente->id,
                    'metodo' => 'eliminar'
                ])?>">Eliminar</a></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>