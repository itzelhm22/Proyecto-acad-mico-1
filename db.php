<?php
$host = "localhost";
$user = "root";
$pass = "1234";
$db   = "papeleria";

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");

if ($conn->connect_error) {
    error_log("Error de conexión: " . $conn->connect_error);
    echo "<h3>Error al conectar con la base de datos. Intente más tarde.</h3>";
    exit;
}
?>