<?php
session_start();
require_once("config/db.php");

$where = "WHERE activo=1";
if(isset($_GET['categoria']) && $_GET['categoria'] != '') {
    $where .= " AND categoria LIKE '%".$_GET['categoria']."%'";
}
if(isset($_GET['certificado']) && $_GET['certificado'] == '1') {
    $where .= " AND certificacion_organica=1";
}
if(isset($_GET['buscar']) && $_GET['buscar'] != '') {
    $where .= " AND (nombre LIKE '%".$_GET['buscar']."%' OR descripcion LIKE '%".$_GET['buscar']."%')";
}
if(isset($_GET['ubicacion']) && $_GET['ubicacion'] != '') {
    $where .= " AND ubicacion LIKE '%".$_GET['ubicacion']."%'";
}
$result = $conn->query("SELECT p.*, u.nombre as agricultor FROM productos p JOIN usuarios u ON p.agricultor_id=u.id $where ORDER BY p.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Catálogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Catálogo de Productos Orgánicos</h2>
    
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-3">
            <input type="text" name="buscar" class="form-control" placeholder="Buscar producto..." value="<?= $_GET['buscar'] ?? '' ?>">
        </div>
        <div class="col-md-2">
            <input type="text" name="categoria" class="form-control" placeholder="Categoría" value="<?= $_GET['categoria'] ?? '' ?>">
        </div>
        <div class="col-md-2">
            <input type="text" name="ubicacion" class="form-control" placeholder="Ubicación" value="<?= $_GET['ubicacion'] ?? '' ?>">
        </div>
        <div class="col-md-2">
            <select name="certificado" class="form-control">
                <option value="">Todas</option>
                <option value="1" <?= (isset($_GET['certificado']) && $_GET['certificado']=='1') ? 'selected' : '' ?>>Solo certificados</option>
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary">Filtrar</button>
            <a href="catalogo.php" class="btn btn-secondary">Limpiar</a>
        </div>
    </form>

    <div class="row">
        <?php while($row = $result->fetch_assoc()): ?>
        <div class="col-md-4 mb-3">
            <div class="card">
                <?php if($row['imagen']): ?>
                <img src="<?= $row['imagen'] ?>" class="card-img-top" style="height:200px;object-fit:cover">
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?= $row['nombre'] ?> <?= $row['certificacion_organica'] ? '🌱' : '' ?></h5>
                    <p class="card-text"><?= substr($row['descripcion'], 0, 100) ?>...</p>
                    <p><b>Precio:</b> $<?= $row['precio'] ?> / <?= $row['unidad'] ?></p>
                    <p><b>Stock:</b> <?= $row['stock'] ?> <?= $row['unidad'] ?></p>
                    <p><b>Agricultor:</b> <?= $row['agricultor'] ?></p>
                    <a href="productos/ver.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Ver Detalles</a>
                    <a href="carrito/agregar.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Agregar al Carrito</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    
    <a href="index.php" class="btn btn-dark mt-3">Volver</a>
</body>
</html>
