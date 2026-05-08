<?php

include 'config/db.php';

$id = $_GET['id'];

$cliente = $conn->query("SELECT * FROM clientes WHERE id=$id");

$c = $cliente->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Editar Cliente</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container mt-5">

<div class="card-custom">

<h2>✏️ Editar Cliente</h2>

<form action="actualizar_cliente.php" method="POST">

<input type="hidden" name="id" value="<?= $c['id'] ?>">

<div class="mb-3">
<input type="text" name="nombre" class="form-control" value="<?= $c['nombre'] ?>">
</div>

<div class="mb-3">
<input type="text" name="cedula" class="form-control" value="<?= $c['cedula'] ?>">
</div>

<div class="mb-3">
<input type="text" name="telefono" class="form-control" value="<?= $c['telefono'] ?>">
</div>

<div class="mb-3">
<input type="text" name="direccion" class="form-control" value="<?= $c['direccion'] ?>">
</div>

<button class="btn btn-success">
Actualizar
</button>

<a href="clientes.php" class="btn btn-secondary">
Volver
</a>

</form>

</div>

</div>

</body>
</html>