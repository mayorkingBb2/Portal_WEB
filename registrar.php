<?php
if(empty($_POST["oculto"]) || empty($_POST["txtNombre"]) || empty($_POST["txtEdad"]) || empty($_POST["txtSigno"]) || $_POST["txtCal1"]==="" || $_POST["txtCal2"]==="" || $_POST["txtCal3"]==="" || $_POST["txtCal4"]==="" || $_POST["txtCal5"]===""){
    header('Location: index.php?mensaje=falta'); exit();
}
include_once "model/conexion.php";
$nombre=$_POST["txtNombre"]; $edad=$_POST["txtEdad"]; $signo=$_POST["txtSigno"];
$c1=$_POST["txtCal1"]; $c2=$_POST["txtCal2"]; $c3=$_POST["txtCal3"]; $c4=$_POST["txtCal4"]; $c5=$_POST["txtCal5"];
$sentencia=$bd->prepare("INSERT INTO persona(nombre,edad,signo,calificacion1,calificacion2,calificacion3,calificacion4,calificacion5) VALUES (?,?,?,?,?,?,?,?);");
$resultado=$sentencia->execute([$nombre,$edad,$signo,$c1,$c2,$c3,$c4,$c5]);
if($resultado){ header('Location: index.php?mensaje=registrado'); } else { header('Location: index.php?mensaje=error'); }
?>