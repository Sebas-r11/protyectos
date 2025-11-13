<?php
session_start();
require_once("../config/db.php");
$id = $_GET['id'];
$result = $conn->query("SELECT p.*, u.nombre as agricultor, (SELECT AVG(calificacion_producto) FROM valoraciones WHERE producto_id=p.id) as promedio, (SELECT AVG(calificacion_agricultor) FROM valoraciones WHERE agricultor_id=p.agricultor_id) as promedio_agri FROM productos p JOIN usuarios u ON p.agricultor_id=u.id WHERE p.id=$id");
$row = $result->fetch_assoc();
$valoraciones = $conn->query("SELECT v.*, u.nombre as cliente FROM valoraciones v JOIN usuarios u ON v.cliente_id=u.id WHERE v.producto_id=$id ORDER BY v.fecha DESC LIMIT 10");
?>
<!DOCTYPE html>
<html>
<head><title>Detalle Producto</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container">
<h2 class="mt-4"><?= $row['nombre'] ?></h2>
<?php if($row['imagen']): ?>
<img src="<?= $row['imagen'] ?>" class="img-fluid mb-3" style="max-width:300px">
<?php endif; ?>
<p><b>Descripción:</b> <?= $row['descripcion'] ?></p>
<p><b>Precio:</b> $<?= $row['precio'] ?> / <?= $row['unidad'] ?></p>
<p><b>Stock:</b> <?= $row['stock'] ?> <?= $row['unidad'] ?></p>
<p><b>Categoría:</b> <?= $row['categoria'] ?></p>
<p><b>Ubicación:</b> <?= $row['ubicacion'] ?></p>
<p><b>Certificación:</b> <?= $row['certificacion_organica'] ? '✓ Orgánico Certificado' : 'Sin certificar' ?></p>
<p><b>Agricultor:</b> <?= $row['agricultor'] ?></p>
<p><b>Calificación Producto:</b> <?= $row['promedio'] ? round($row['promedio'], 1) . ' ⭐ ('.str_repeat('⭐', round($row['promedio'])).')' : 'Sin calificaciones' ?></p>
<p><b>Calificación Agricultor:</b> <?= $row['promedio_agri'] ? round($row['promedio_agri'], 1) . ' ⭐ ('.str_repeat('⭐', round($row['promedio_agri'])).')' : 'Sin calificaciones' ?></p>
<a href="index.php" class="btn btn-secondary">Volver</a>
<a href="../carrito/agregar.php?id=<?= $row['id'] ?>" class="btn btn-success">Agregar al Carrito</a>
<a href="../valoraciones/crear.php?producto_id=<?= $row['id'] ?>" class="btn btn-warning">Valorar</a>

<hr class="mt-5">
<h4>Comentarios y Valoraciones</h4>
<?php while($val = $valoraciones->fetch_assoc()): ?>
<div class="card mb-2">
    <div class="card-body">
        <p><b><?= $val['cliente'] ?></b> - <?= date('d/m/Y', strtotime($val['fecha'])) ?></p>
        <p>Producto: <?= str_repeat('⭐', $val['calificacion_producto']) ?> | Agricultor: <?= str_repeat('⭐', $val['calificacion_agricultor']) ?></p>
        <p><?= $val['comentario'] ?></p>
    </div>
</div>
<?php endwhile; ?>
</body>
</html>
