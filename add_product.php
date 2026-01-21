<?php
include 'db.php';

if (!isset($_POST['nombre'], $_POST['precio'], $_POST['stock'])) {
    header("Location: index.php?error=Faltan+datos");
    exit;
}

$nombre = trim($_POST['nombre']);
$precio = floatval($_POST['precio']);
$stock = intval($_POST['stock']);

if ($nombre === '' || $precio <= 0 || $stock < 0) {
    header("Location: index.php?error=Datos+inválidos");
    exit;
}

$stmt = $conn->prepare("INSERT INTO productos (nombre, precio, stock) VALUES (?, ?, ?)");
$stmt->bind_param("sdi", $nombre, $precio, $stock);

if ($stmt->execute()) {
    header("Location: index.php?success=Producto+agregado+correctamente");
} else {
    header("Location: index.php?error=Error+al+agregar+producto");
}

$stmt->close();
?>