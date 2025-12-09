<?php
include "../Datos/Conexion.php";
include "../Datos/Paciente.php";

$a = new Paciente();

if($_POST){
    $accion = $_POST['metodo'];
    unset($_POST['metodo']);
    call_user_func([$a,$accion],(object) $_POST);
    header('location:index.php');
}

$paciente = $a->encontrar($_GET['id'] ?? 0);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $_GET['id'] ?? 0 ?>">
        <input type="hidden" name="metodo" value="<?php echo $_GET['metodo'] ?? "crear"?>">
        Nombres:
        <input type="text" name="nombres" id="" value="<?php echo $paciente?->nombres;?>">
        <br>
        Apellidos:
        <input type="text" name="apellidos" id="" value="<?php echo $paciente?->apellidos;?>">
        <br>
        Edad:
        <input type="text" name="edad" id="" value="<?php echo $paciente?->edad;?>">
        <br>
        <input type="submit" value="<?php echo $_GET['metodo'] ?? 'crear'?>">
    </form>
</body>
</html>