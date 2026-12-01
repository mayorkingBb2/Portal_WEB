<?php
    if(!isset($_POST['codigo'])){
        header('Location: index.php?mensaje=error');
        exit();
    }

    include 'model/conexion.php';
    $codigo = $_POST['codigo'];
    $nombre = $_POST['txtNombre'];
    $edad = $_POST['txtEdad'];
    $signo = $_POST['txtSigno'];
    $cal1 = $_POST['txtCal1'];
    $cal2 = $_POST['txtCal2'];
    $cal3 = $_POST['txtCal3'];
    $cal4 = $_POST['txtCal4'];
    $cal5 = $_POST['txtCal5'];

    $sentencia = $bd->prepare("UPDATE persona SET nombre = ?, edad = ?, signo = ?, calificacion1 = ?, calificacion2 = ?, calificacion3 = ?, calificacion4 = ?, calificacion5 = ? where codigo = ?;");
    $resultado = $sentencia->execute([$nombre, $edad, $signo, $cal1, $cal2, $cal3, $cal4, $cal5, $codigo]);

    if ($resultado === TRUE) {
        header('Location: index.php?mensaje=editado');
    } else {
        header('Location: index.php?mensaje=error');
        exit();
    }
?>