<?php
include 'db.php';

if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    header("Location: index.php?error=ID+inválido+para+eliminación");
    exit;
}

$id = intval($_POST['id']);

$stmt = $conn->prepare("DELETE FROM productos WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php?success=Producto+eliminado+correctamente");
} else {
    header("Location: index.php?error=No+se+pudo+eliminar+el+producto");
}

$stmt->close();
?>