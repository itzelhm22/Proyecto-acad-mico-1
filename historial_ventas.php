<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Historial de Ventas</title>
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
        thead th {
            position: sticky;
            top: 0;
            background-color: #0284c7;
            color: white;
            z-index: 10;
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
        /* Botón regresar */
        .btn-outline-info {
            transition: background-color 0.3s ease;
        }
        .btn-outline-info:hover {
            background-color: #0284c7;
            color: white;
            border-color: #0284c7;
        }
        /* Responsive para tabla */
        @media (max-width: 768px) {
            .table-responsive {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h1 class="fw-bold text-info"><i class="bi bi-clock-history"></i> Historial de Ventas</h1>
        <a href="index.php" class="btn btn-outline-info d-flex align-items-center gap-2" data-bs-toggle="tooltip" title="Regresar al inventario">
            <i class="bi bi-arrow-left-circle fs-5"></i> Regresar
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Fecha de Venta</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $ventas = $conn->query("SELECT hv.*, p.nombre FROM historial_ventas hv JOIN productos p ON hv.producto_id = p.id ORDER BY hv.fecha_venta DESC");
                    while ($row = $ventas->fetch_assoc()) {
                        echo "<tr>
                            <td>{$row['nombre']}</td>
                            <td>{$row['cantidad']}</td>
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
