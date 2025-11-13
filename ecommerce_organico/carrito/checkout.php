<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$result = $conn->query("SELECT c.*, p.nombre, p.precio FROM carrito c JOIN productos p ON c.producto_id=p.id WHERE c.usuario_id=".$_SESSION['usuario_id']);
$total = 0;
$items = [];
while($row = $result->fetch_assoc()) {
    $items[] = $row;
    $total += $row['precio'] * $row['cantidad'];
}
if(empty($items)) {
    header("Location: index.php");
    exit;
}

$usuario = $conn->query("SELECT direccion FROM usuarios WHERE id=".$_SESSION['usuario_id'])->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Finalizar Pedido</h2>
    
    <div class="row">
        <div class="col-md-6">
            <h4>Resumen del Pedido</h4>
            <table class="table table-sm">
                <?php foreach($items as $item): ?>
                <tr>
                    <td><?= $item['nombre'] ?></td>
                    <td><?= $item['cantidad'] ?> x $<?= $item['precio'] ?></td>
                    <td>$<?= number_format($item['cantidad'] * $item['precio'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="2"><b>TOTAL:</b></td>
                    <td><b>$<?= number_format($total, 2) ?></b></td>
                </tr>
            </table>
        </div>
        
        <div class="col-md-6">
            <h4>Datos de Entrega</h4>
            <form method="POST" action="crear.php">
                <div class="mb-3">
                    <label>Dirección de Entrega</label>
                    <textarea name="direccion_entrega" class="form-control" required><?= $usuario['direccion'] ?></textarea>
                </div>
                <div class="mb-3">
                    <label>Método de Pago</label>
                    <select name="metodo_pago" class="form-control" required>
                        <option value="Efectivo">Efectivo</option>
                        <option value="Tarjeta">Tarjeta</option>
                        <option value="Transferencia">Transferencia</option>
                    </select>
                </div>
                <input type="hidden" name="total" value="<?= $total ?>">
                <button class="btn btn-success">Confirmar Pedido</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</body>
</html>
