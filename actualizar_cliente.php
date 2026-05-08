<?php

include 'config/db.php';

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$cedula = $_POST['cedula'];
$telefono = $_POST['telefono'];
$direccion = $_POST['direccion'];

$sql = "UPDATE clientes SET

nombre='$nombre',
cedula='$cedula',
telefono='$telefono',
direccion='$direccion'

WHERE id=$id";

$conn->query($sql);

header("Location: clientes.php");

?>