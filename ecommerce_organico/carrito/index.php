<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$result = $conn->query("SELECT c.*, p.nombre, p.precio, p.unidad, p.stock FROM carrito c JOIN productos p ON c.producto_id=p.id WHERE c.usuario_id=".$_SESSION['usuario_id']);
$total = 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Carrito</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Mi Carrito de Compras 🛒</h2>
    
    <table class="table">
        <tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th>Acciones</th></tr>
        <?php while($row = $result->fetch_assoc()): 
            $subtotal = $row['precio'] * $row['cantidad'];
            $total += $subtotal;
        ?>
        <tr>
            <td><?= $row['nombre'] ?></td>
            <td>$<?= $row['precio'] ?> / <?= $row['unidad'] ?></td>
            <td>
                <form method="POST" action="modificar.php" class="d-inline">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="number" name="cantidad" value="<?= $row['cantidad'] ?>" min="1" max="<?= $row['stock'] ?>" style="width:70px">
                    <button class="btn btn-sm btn-primary">✓</button>
                </form>
            </td>
            <td>$<?= number_format($subtotal, 2) ?></td>
            <td>
                <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
        <tr>
            <td colspan="3" class="text-end"><b>TOTAL:</b></td>
            <td colspan="2"><b>$<?= number_format($total, 2) ?></b></td>
        </tr>
    </table>
    
    <a href="../catalogo.php" class="btn btn-secondary">Seguir Comprando</a>
    <a href="vaciar.php" class="btn btn-warning">Vaciar Carrito</a>
    <?php if($total > 0): ?>
    <a href="checkout.php" class="btn btn-success">Proceder al Checkout</a>
    <?php endif; ?>
</body>
</html>
