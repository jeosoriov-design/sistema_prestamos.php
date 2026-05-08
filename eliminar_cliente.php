<?php

include 'config/db.php';

$id = $_GET['id'];

$conn->query("DELETE FROM clientes WHERE id=$id");

header("Location: clientes.php");

?>