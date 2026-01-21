<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db.php';

$total = $conn->query("SELECT SUM(total) AS total FROM ventas")->fetch_assoc()['total'] ?? 0;

$productos = $conn->query("SELECT * FROM productos");
$historial = $conn->query("
    SELECT v.id, p.nombre, v.cantidad, p.precio AS precio_unitario, v.total, v.fecha_venta 
    FROM ventas v 
    JOIN productos p ON v.producto_id = p.id
    ORDER BY v.fecha_venta DESC
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Inventario de Papelería</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet" />
    <style>
        body {
            background-color: #1e293b;
            color: #f1f5f9;
            font-family: 'Montserrat', sans-serif;
        }
        .card {
            background-color: #334155;
            border-radius: 1rem;
            box-shadow: 0 0 15px rgba(0, 123, 255, 0.4);
        }
        .card-title {
            color: #38bdf8;
            font-weight: 700;
        }
        .btn-success {
            background-color: #0ea5e9;
            border-color: #0ea5e9;
            transition: background-color 0.3s ease;
        }
        .btn-success:hover {
            background-color: #0284c7;
            border-color: #0284c7;
        }
        .btn-primary {
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #025ea1;
            border-color: #025ea1;
        }
        .btn-danger {
            transition: background-color 0.3s ease;
        }
        .btn-danger:hover {
            background-color: #b91c1c;
            border-color: #b91c1c;
        }
        thead th {
            position: sticky;
            top: 0;
            background-color: #0284c7;
            color: white;
            z-index: 10;
        }
        /* Ocultar columnas Ingreso y Egreso en móviles */
        @media (max-width: 768px) {
            .col-ingreso, .col-egreso {
                display: none;
            }
        }
        /* Alertas color */
        .alert-success {
            background-color: #065f46;
            border-color: #065f46;
            color: #a7f3d0;
        }
        .alert-danger {
            background-color: #7f1d1d;
            border-color: #7f1d1d;
            color: #fecaca;
        }
        /* Resaltar totales en historial */
        .table tbody tr td:nth-child(5) {
            font-weight: 700;
            color: #22c55e;
        }
        /* Tabla responsive scroll horizontal */
        .table-responsive {
            overflow-x: auto;
        }
    </style>
</head>
<body>
<div class="container py-5">

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_GET['success']) ?>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_GET['error']) ?>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <h1 class="fw-bold text-info mb-4"><i class="bi bi-box-seam"></i> Inventario de Papelería</h1>

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-4" id="mainTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="inventario-tab" data-bs-toggle="tab" data-bs-target="#inventario" type="button" role="tab" aria-controls="inventario" aria-selected="true">
          <i class="bi bi-bag"></i> Inventario
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="historial-tab" data-bs-toggle="tab" data-bs-target="#historial" type="button" role="tab" aria-controls="historial" aria-selected="false">
          <i class="bi bi-clock-history"></i> Historial de Ventas
        </button>
      </li>
    </ul>

    <div class="tab-content" id="mainTabsContent">
      <!-- Inventario Tab -->
      <div class="tab-pane fade show active" id="inventario" role="tabpanel" aria-labelledby="inventario-tab">

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title mb-3">Agregar nuevo producto</h5>
                <form action="add_product.php" method="POST" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="nombre" class="form-control" placeholder="Nombre del producto" required />
                    </div>
                    <div class="col-md-3">
                        <input type="number" step="0.01" name="precio" class="form-control" placeholder="Precio ($)" required />
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="stock" class="form-control" placeholder="Cantidad inicial" required />
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-success w-100" data-bs-toggle="tooltip" title="Agregar producto">
                            <i class="bi bi-plus-circle"></i> Agregar
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3"><i class="bi bi-clipboard-data"></i> Productos en Inventario</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>Nombre</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th class="col-ingreso">Ingreso</th>
                                <th class="col-egreso">Egreso</th>
                                <th>Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        while ($row = $productos->fetch_assoc()) {
                            echo "<tr>
                                <td>{$row['nombre']}</td>
                                <td>\${$row['precio']}</td>
                                <td>{$row['stock']}</td>
                                <td class='col-ingreso'>
                                    <form action='update_stock.php' method='POST' class='d-flex justify-content-center'>
                                        <input type='hidden' name='id' value='{$row['id']}' />
                                        <input type='number' name='cantidad' min='1' class='form-control form-control-sm me-1 w-50' placeholder='Cantidad' />
                                        <button name='accion' value='ingreso' class='btn btn-primary btn-sm' data-bs-toggle='tooltip' title='Agregar stock'>
                                            <i class='bi bi-plus-lg'></i>
                                        </button>
                                    </form>
                                </td>
                                <td class='col-egreso'>
                                    <form action='update_stock.php' method='POST' class='d-flex justify-content-center'>
                                        <input type='hidden' name='id' value='{$row['id']}' />
                                        <input type='number' name='cantidad' min='1' class='form-control form-control-sm me-1 w-50' placeholder='Cantidad' />
                                        <button name='accion' value='egreso' class='btn btn-danger btn-sm' data-bs-toggle='tooltip' title='Reducir stock'>
                                            <i class='bi bi-dash-lg'></i>
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <form action='delete_product.php' method='POST'>
                                        <input type='hidden' name='id' value='{$row['id']}' />
                                        <button class='btn btn-outline-danger btn-sm' onclick='return confirm(\"¿Eliminar este producto?\")' data-bs-toggle='tooltip' title='Eliminar'>
                                            <i class='bi bi-trash'></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>";
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card text-white bg-success shadow">
                    <div class="card-body d-flex align-items-center gap-3">
                        <i class="bi bi-cash-coin fs-1"></i>
                        <div>
                            <h5>Total de Ventas</h5>
                            <h3>$<?php echo number_format($total, 2); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

      </div>

      <!-- Historial Tab -->
      <div class="tab-pane fade" id="historial" role="tabpanel" aria-labelledby="historial-tab">

        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3"><i class="bi bi-clock-history"></i> Historial de Ventas</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th># Venta</th>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio Unitario</th>
                                <th>Total</th>
                                <th>Fecha de Venta</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        while ($row = $historial->fetch_assoc()) {
                            echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['nombre']}</td>
                                <td>{$row['cantidad']}</td>
                                <td>$" . number_format($row['precio_unitario'], 2) . "</td>
                                <td><strong>$" . number_format($row['total'], 2) . "</strong></td>
                                <td>{$row['fecha_venta']}</td>
                            </tr>";
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

      </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Activar tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>
</body>
</html>




