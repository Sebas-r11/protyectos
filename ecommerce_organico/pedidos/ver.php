<?php
session_start();
require_once("../config/db.php");
$id = $_GET['id'];
$pedido = $conn->query("SELECT p.*, u.nombre as cliente, u.email FROM pedidos p JOIN usuarios u ON p.cliente_id=u.id WHERE p.id=$id")->fetch_assoc();
$detalle = $conn->query("SELECT d.*, pr.nombre FROM detalle_pedido d JOIN productos pr ON d.producto_id=pr.id WHERE d.pedido_id=$id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detalle del Pedido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Pedido <?= $pedido['codigo'] ?></h2>
    
    <div class="card mb-3">
        <div class="card-body">
            <p><b>Cliente:</b> <?= $pedido['cliente'] ?> (<?= $pedido['email'] ?>)</p>
            <p><b>Fecha:</b> <?= date('d/m/Y H:i', strtotime($pedido['fecha'])) ?></p>
            <p><b>Dirección de Entrega:</b> <?= $pedido['direccion_entrega'] ?></p>
            <p><b>Método de Pago:</b> <?= $pedido['metodo_pago'] ?></p>
            <p><b>Estado:</b> <span class="badge bg-warning"><?= ucfirst($pedido['estado']) ?></span></p>
        </div>
    </div>
    
    <h4>Productos</h4>
    <table class="table">
        <tr><th>Producto</th><th>Cantidad</th><th>Precio Unit.</th><th>Subtotal</th></tr>
        <?php while($row = $detalle->fetch_assoc()): ?>
        <tr>
            <td><?= $row['nombre'] ?></td>
            <td><?= $row['cantidad'] ?></td>
            <td>$<?= number_format($row['precio_unitario'], 2) ?></td>
            <td>$<?= number_format($row['cantidad'] * $row['precio_unitario'], 2) ?></td>
        </tr>
        <?php endwhile; ?>
        <tr>
            <td colspan="3" class="text-end"><b>TOTAL:</b></td>
            <td><b>$<?= number_format($pedido['total'], 2) ?></b></td>
        </tr>
    </table>
    
    <a href="index.php" class="btn btn-dark">Volver</a>
</body>
</html>
