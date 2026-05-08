<?php

include 'config/db.php';

$nombre = $_POST['nombre'];
$cedula = $_POST['cedula'];
$telefono = $_POST['telefono'];
$direccion = $_POST['direccion'];

$sql = "INSERT INTO clientes(nombre,cedula,telefono,direccion)
VALUES('$nombre','$cedula','$telefono','$direccion')";

$conn->query($sql);

header("Location: clientes.php");

?>