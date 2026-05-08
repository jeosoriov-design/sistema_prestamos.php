<?php

include 'config/db.php';

$id = $_GET['id'];

$conn->query("DELETE FROM pagos WHERE id=$id");

header("Location: pagos.php");

?>