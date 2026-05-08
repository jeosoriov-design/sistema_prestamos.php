<?php
include 'config/db.php';

$empleados = $conn->query("SELECT * FROM empleados");
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Empleados</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container mt-5">

<div class="card-custom">

<h2 class="mb-4">🧑‍💼 Gestión de Empleados</h2>

<form action="guardar_empleado.php" method="POST">

<div class="row g-3">

<div class="col-md-4">
<input type="text"
name="nombre"
class="form-control"
placeholder="Nombre"
required>
</div>

<div class="col-md-3">
<input type="text"
name="cargo"
class="form-control"
placeholder="Cargo"
required>
</div>

<div class="col-md-3">
<input type="email"
name="correo"
class="form-control"
placeholder="Correo">
</div>

<div class="col-md-2">
<button class="btn btn-success w-100">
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
<th>Cargo</th>
<th>Correo</th>
<th>Acciones</th>

</tr>

</thead>

<tbody>

<?php while($e = $empleados->fetch_assoc()) { ?>

<tr>

<td><?= $e['id'] ?></td>
<td><?= $e['nombre'] ?></td>
<td><?= $e['cargo'] ?></td>
<td><?= $e['correo'] ?></td>

<td>

<a href="editar_empleado.php?id=<?= $e['id'] ?>"
class="btn btn-warning btn-sm">
Editar
</a>

<a href="eliminar_empleado.php?id=<?= $e['id'] ?>"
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