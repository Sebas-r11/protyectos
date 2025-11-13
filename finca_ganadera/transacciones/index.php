<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$result = $conn->query("SELECT t.*, a.arete, a.especie FROM transacciones t JOIN animales a ON t.animal_id=a.id ORDER BY t.fecha_transaccion DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Transacciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">💰 Ventas y Compras de Animales</h2>
    
    <table class="table table-striped">
        <tr>
            <th>Fecha</th>
            <th>Tipo</th>
            <th>Arete</th>
            <th>Especie</th>
            <th>Tercero</th>
            <th>Documento</th>
            <th>Precio</th>
            <th>Pago</th>
            <th>Acciones</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= date('d/m/Y', strtotime($row['fecha_transaccion'])) ?></td>
            <td><span class="badge bg-<?= $row['tipo']=='Compra' ? 'success' : 'danger' ?>"><?= $row['tipo'] ?></span></td>
            <td><b><?= $row['arete'] ?></b></td>
            <td><?= $row['especie'] ?></td>
            <td><?= $row['nombre_tercero'] ?></td>
            <td><?= $row['documento'] ?></td>
            <td>$<?= number_format($row['precio'], 2) ?></td>
            <td><?= $row['metodo_pago'] ?></td>
            <td>
                <a href="ver.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Ver</a>
                <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <a href="../index.php" class="btn btn-dark">Volver</a>
    <a href="crear.php" class="btn btn-success">Nueva Transacción</a>
    <a href="excel.php" class="btn btn-success">Exportar Excel</a>
</body>
</html>
