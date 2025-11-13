<?php
session_start();
require_once("../config/db.php");
$result = $conn->query("SELECT v.*, u.nombre as cliente, p.nombre as producto, a.nombre as agricultor FROM valoraciones v JOIN usuarios u ON v.cliente_id=u.id JOIN productos p ON v.producto_id=p.id JOIN usuarios a ON v.agricultor_id=a.id ORDER BY v.fecha DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Valoraciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Todas las Valoraciones</h2>
    
    <table class="table">
        <tr><th>Fecha</th><th>Cliente</th><th>Producto</th><th>⭐ Producto</th><th>Agricultor</th><th>⭐ Agricultor</th><th>Comentario</th></tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= date('d/m/Y', strtotime($row['fecha'])) ?></td>
            <td><?= $row['cliente'] ?></td>
            <td><?= $row['producto'] ?></td>
            <td><?= str_repeat('⭐', $row['calificacion_producto']) ?></td>
            <td><?= $row['agricultor'] ?></td>
            <td><?= str_repeat('⭐', $row['calificacion_agricultor']) ?></td>
            <td><?= substr($row['comentario'], 0, 50) ?>...</td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <a href="../index.php" class="btn btn-dark">Volver</a>
    <a href="pdf.php" class="btn btn-danger">Exportar PDF</a>
    <a href="csv.php" class="btn btn-success">Exportar CSV</a>
</body>
</html>
