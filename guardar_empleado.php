<?php

include 'config/db.php';

$nombre = $_POST['nombre'];
$cargo = $_POST['cargo'];
$correo = $_POST['correo'];

$sql = "INSERT INTO empleados(nombre,cargo,correo)
VALUES('$nombre','$cargo','$correo')";

$conn->query($sql);

header("Location: empleados.php");

?>