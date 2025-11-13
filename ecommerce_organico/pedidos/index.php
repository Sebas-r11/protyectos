<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$result = $conn->query("SELECT * FROM pedidos WHERE cliente_id=".$_SESSION['usuario_id']." ORDER BY fecha DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Mis Pedidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Mis Pedidos</h2>
    
    <?php if(isset($_GET['success'])): ?>
    <div class="alert alert-success">¡Pedido realizado exitosamente!</div>
    <?php endif; ?>
    
    <table class="table">
        <tr><th>Código</th><th>Fecha</th><th>Total</th><th>Estado</th><th>Acciones</th></tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['codigo'] ?></td>
            <td><?= date('d/m/Y H:i', strtotime($row['fecha'])) ?></td>
            <td>$<?= number_format($row['total'], 2) ?></td>
            <td>
                <?php
                $badges = [
                    'pendiente' => 'warning',
                    'procesando' => 'info',
                    'enviado' => 'primary',
                    'entregado' => 'success',
                    'cancelado' => 'danger'
                ];
                ?>
                <span class="badge bg-<?= $badges[$row['estado']] ?>"><?= ucfirst($row['estado']) ?></span>
            </td>
            <td>
                <a href="ver.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Ver Detalle</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <a href="../index.php" class="btn btn-dark">Volver</a>
    <a href="pdf.php" class="btn btn-danger">Exportar PDF</a>
    <a href="csv.php" class="btn btn-success">Exportar CSV</a>
</body>
</html>
