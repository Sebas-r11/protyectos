<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
require_once("config/db.php");

$total_productos = $conn->query("SELECT COUNT(*) as total FROM productos WHERE activo=1")->fetch_assoc()['total'];
$total_pedidos = $conn->query("SELECT COUNT(*) as total FROM pedidos")->fetch_assoc()['total'];
$total_usuarios = $conn->query("SELECT COUNT(*) as total FROM usuarios WHERE tipo='cliente'")->fetch_assoc()['total'];
$items_carrito = 0;
if(isset($_SESSION['usuario_id'])) {
    $items_carrito = $conn->query("SELECT COUNT(*) as total FROM carrito WHERE usuario_id=".$_SESSION['usuario_id'])->fetch_assoc()['total'];
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ecommerce Orgánico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">🌱 Ecommerce Orgánico</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="catalogo.php">Catálogo</a></li>
                    <?php if($_SESSION['tipo'] == 'agricultor' || $_SESSION['tipo'] == 'admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="productos/index.php">Mis Productos</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="carrito/index.php">🛒 Carrito (<?= $items_carrito ?>)</a></li>
                    <li class="nav-item"><a class="nav-link" href="pedidos/index.php">Mis Pedidos</a></li>
                    <li class="nav-item"><a class="nav-link" href="valoraciones/index.php">Valoraciones</a></li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><span class="nav-link">👤 <?= $_SESSION['usuario'] ?> (<?= $_SESSION['tipo'] ?>)</span></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Salir</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container">
        <h1 class="mt-4">Dashboard - Ecommerce Orgánico</h1>
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-bg-success mb-3">
                    <div class="card-header">Productos Activos</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $total_productos ?></h4>
                        <p class="card-text">Disponibles</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-info mb-3">
                    <div class="card-header">Pedidos</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $total_pedidos ?></h4>
                        <p class="card-text">Total</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-warning mb-3">
                    <div class="card-header">Clientes</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $total_usuarios ?></h4>
                        <p class="card-text">Registrados</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-primary mb-3">
                    <div class="card-header">Carrito</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $items_carrito ?></h4>
                        <p class="card-text">Items</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <a href="catalogo.php" class="btn btn-success">Ver Catálogo</a>
            <a href="carrito/index.php" class="btn btn-primary">Mi Carrito</a>
            <a href="pedidos/index.php" class="btn btn-info">Mis Pedidos</a>
            <?php if($_SESSION['tipo'] == 'agricultor' || $_SESSION['tipo'] == 'admin'): ?>
            <a href="productos/index.php" class="btn btn-warning">Gestionar Productos</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
