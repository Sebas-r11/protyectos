<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bolsa Agrícola</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Bolsa Agrícola</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Mostrar menú">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="productos/index.php">Productos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="cotizaciones/index.php">Cotizaciones</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="subastas/index.php">Subastas</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="transacciones/index.php">Transacciones</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.php">Cerrar Sesión</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<br>
<div class="container">
<?php
require_once("config/db.php");

// Total productos
$res1 = $conn->query("SELECT COUNT(*) AS total FROM productos");
$total_productos = $res1->fetch_assoc()['total'];

// Total cotizaciones
$res2 = $conn->query("SELECT COUNT(*) AS total FROM cotizaciones");
$total_cotizaciones = $res2->fetch_assoc()['total'];

// Total subastas
$res3 = $conn->query("SELECT COUNT(*) AS total FROM subastas");
$total_subastas = $res3->fetch_assoc()['total'];

// Total transacciones
$res4 = $conn->query("SELECT COUNT(*) AS total FROM transacciones");
$total_transacciones = $res4->fetch_assoc()['total'];

$conn->close();
?>
        <h1 class="mt-4">Dashboard Bolsa Agrícola</h1>
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-bg-success mb-3">
                    <div class="card-header">Productos</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $total_productos ?></h4>
                        <p class="card-text">disponibles</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-warning mb-3">
                    <div class="card-header">Cotizaciones</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $total_cotizaciones ?></h4>
                        <p class="card-text">activas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-info mb-3">
                    <div class="card-header">Subastas</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $total_subastas ?></h4>
                        <p class="card-text">en curso</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-primary mb-3">
                    <div class="card-header">Transacciones</div>
                    <div class="card-body">
                        <h4 class="card-title"><?= $total_transacciones ?></h4>
                        <p class="card-text">realizadas</p>
                    </div>
                </div>
            </div>
        </div>
</div>
</body>
</html>
