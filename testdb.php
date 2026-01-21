<?php
$host = "localhost";
$user = "root";
$pass = "1234";
$db   = "papeleria";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error al conectar: " . $conn->connect_error);
}
echo "Conexión exitosa";
?>
