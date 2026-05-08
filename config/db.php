<?php
/*
===========================================
2. ARCHIVO config/db.php
===========================================
*/
?>

<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "prestamos_db";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>