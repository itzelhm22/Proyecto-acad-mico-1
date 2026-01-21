<?php
include 'db.php';

if (!isset($_POST['id'], $_POST['cantidad'], $_POST['accion'])) {
    header("Location: index.php?error=Faltan+datos");
    exit;
}

$id = (int) $_POST['id'];
$cantidad = (int) $_POST['cantidad'];
$accion = $_POST['accion'];

if ($id <= 0 || $cantidad <= 0 || !in_array($accion, ['ingreso', 'egreso'])) {
    header("Location: index.php?error=Datos+inválidos");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: index.php?error=Producto+no+encontrado");
    exit;
}

$producto = $result->fetch_assoc();
$precio_unitario = (float) $producto['precio'];

if ($accion === 'ingreso') {
    $stmt = $conn->prepare("UPDATE productos SET stock = stock + ? WHERE id = ?");
    $stmt->bind_param("ii", $cantidad, $id);
    $stmt->execute();
    header("Location: index.php?success=Stock+ingresado+correctamente");
} elseif ($accion === 'egreso') {
    if ((int)$producto['stock'] < $cantidad) {
        header("Location: index.php?error=Stock+insuficiente");
        exit;
    }

    $conn->begin_transaction();

    try {
        $stmt = $conn->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
        $stmt->bind_param("ii", $cantidad, $id);
        $stmt->execute();

        $total = $precio_unitario * $cantidad;
        $stmt = $conn->prepare("INSERT INTO ventas (producto_id, cantidad, total) VALUES (?, ?, ?)");
        $stmt->bind_param("iid", $id, $cantidad, $total);
        $stmt->execute();

        $stmt = $conn->prepare("INSERT INTO historial_ventas (producto_id, cantidad) VALUES (?, ?)");
        $stmt->bind_param("ii", $id, $cantidad);
        $stmt->execute();

        $conn->commit();
        header("Location: index.php?success=Venta+registrada+correctamente");
    } catch (Exception $e) {
        $conn->rollback();
        error_log("Error al registrar egreso: " . $e->getMessage());
        header("Location: index.php?error=No+se+pudo+registrar+la+venta");
    }
}
?>