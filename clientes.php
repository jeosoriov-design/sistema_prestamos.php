<?php
include 'config/db.php';

$clientes = $conn->query("SELECT * FROM clientes");
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Clientes</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container mt-5">

<div class="card-custom">

<h2 class="mb-4">👥 Gestión de Clientes</h2>

<form action="guardar_cliente.php" method="POST">

<div class="row g-3">

<div class="col-md-3">
<input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
</div>

<div class="col-md-2">
<input type="text" name="cedula" class="form-control" placeholder="Cédula">
</div>

<div class="col-md-2">
<input type="text" name="telefono" class="form-control" placeholder="Teléfono">
</div>

<div class="col-md-3">
<input type="text" name="direccion" class="form-control" placeholder="Dirección">
</div>

<div class="col-md-2">
<button class="btn btn-primary w-100">
Guardar
</button>
</div>

</div>

</form>

<hr>

<table class="table table-hover">

<thead>

<tr>

<th>ID</th>
<th>Nombre</th>
<th>Cédula</th>
<th>Teléfono</th>
<th>Dirección</th>
<th>Acciones</th>

</tr>

</thead>

<tbody>

<?php while($c = $clientes->fetch_assoc()) { ?>

<tr>

<td><?= $c['id'] ?></td>
<td><?= $c['nombre'] ?></td>
<td><?= $c['cedula'] ?></td>
<td><?= $c['telefono'] ?></td>
<td><?= $c['direccion'] ?></td>

<td>

<a href="editar_cliente.php?id=<?= $c['id'] ?>"
class="btn btn-warning btn-sm">
Editar
</a>

<a href="eliminar_cliente.php?id=<?= $c['id'] ?>"
class="btn btn-danger btn-sm">
Eliminar
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<a href="index.php" class="btn btn-secondary">
Volver
</a>

</div>

</div>

</body>
</html>